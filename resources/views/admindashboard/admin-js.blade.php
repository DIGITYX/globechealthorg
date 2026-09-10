<style>
    /* Consistent search box across all old-student / institute DataTables */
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
    // outside $(document).ready — can use it)
    // Mobile & Aadhaar inputs — digits only, capped at 10 / 12 digits
    // (works across all admission forms: new, old, 22-26).
    $(document).on('input', '#applicant-mobile-no, #old-mobile-number, #s226-mobile-number', function () {
        this.value = this.value.replace(/\D/g, '').slice(0, 10);
    });
    $(document).on('input', '#applicant-aadhaar-no, #old-aadhaar-no, #s226-aadhaar-no', function () {
        this.value = this.value.replace(/\D/g, '').slice(0, 12);
    });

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

    // Date helpers — top-level scope so ALL blocks (inside and outside
    // $(document).ready) can use them: session, old session, 22-26 session.
    function convertDateToIso(dateStr) {
        if (!dateStr) return '';
        const m = dateStr.trim().match(/^(\d{2})\/(\d{2})\/(\d{4})$/);
        if (!m) return dateStr;
        return `${m[3]}-${m[2]}-${m[1]}`;
    }

    function formatDateForDisplay(isoDate) {
        if (!isoDate) return '';
        const m = isoDate.trim().match(/^(\d{4})-(\d{2})-(\d{2})$/);
        if (!m) return isoDate;
        return `${m[3]}/${m[2]}/${m[1]}`;
    }

    // Expand abbreviated years in a session: "2024-25" → "2024", "2025"
    // (also handles the full "2024-2025" format). The century is taken from
    // the first full 4-digit year in the session. Top-level scope so ALL
    // blocks (inside and outside $(document).ready) can use it — the seat
    // occupied year dropdown + batch-month loading depend on it.
    function instExpandSessionYear(p, baseYear) {
        p = String(p || '').trim();
        if (/^\d{2}$/.test(p)) {
            var century = (/^\d{4}$/.test(String(baseYear || ''))) ? String(baseYear).slice(0, 2) : '20';
            return century + p;
        }
        return p;
    }

    // Prefill the AHA Edge update modal from its stored record. Top-level scope
    // so the (outer-scope) update-aha-edge-tr click handler can call it.
    function prefillAhaEdgeModal() {
        const item = $('#update-aha-edge-modal').data('item');
        if (!item) return;
        $('#update-aha-edge-title').val(item.title || '');
        $('#update-aha-edge-short-desc').val(item.short_desc || '');
        if (window.updateAhaEdgeQuill) {
            window.updateAhaEdgeQuill.root.innerHTML = item.content || '';
        }
    }

    // Check seat availability before admission
    function checkSeatBeforeAdmission(courseSelector, sessionSelector, monthSelector) {
        $(courseSelector).on('change', function() {
            checkAvailability();
        });
        $(sessionSelector).on('change', function() {
            checkAvailability();
        });
        $(monthSelector).on('change', function() {
            checkAvailability();
        });

    function checkAvailability() {
            const course = $(courseSelector).val();
            const session = $(sessionSelector).val();
            const month = $(monthSelector).val();

            if (!course) return;

            $.ajax({
                url: "{{ route('academics-check-seat') }}",
                type: 'GET',
                data: { course: course, session: session, month: month },
                success: function(response) {
                    if (response.full) {
                        $('.seat-availability-warning').remove();
                        $(courseSelector).after(`
                            <div class="alert alert-danger mt-2 seat-availability-warning" role="alert">
                                <i class="bi bi-exclamation-circle me-2"></i>
                                <strong>No seats available!</strong> ${response.message}
                            </div>
                        `);
                        $('#add-student-form-submit').prop('disabled', true);
                    } else {
                        $('.seat-availability-warning').remove();
                        $('#add-student-form-submit').prop('disabled', false);
                    }
                }
            });
        }
    }

    $(document).ready(function() {
        // Never serve a cached AJAX GET in the admin panel — lists fetched after
        // approve/reject/marks actions must always reflect the current DB state
        // (fixes rows that kept showing until a manual page refresh).
        $.ajaxSetup({ cache: false });

        const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]')
        const tooltipList = [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl))

            // initialize jQuery UI datepicker for dd/mm/yyyy inputs
            if ($.fn.datepicker) {
                $('.datepicker').datepicker({ dateFormat: 'dd/mm/yy' });
            }
            // ensure datepicker initializes when field receives focus (in case script loads later)
            $(document).on('focus', '.datepicker', function() {
                if ($.fn.datepicker && !$(this).hasClass('hasDatepicker')) {
                    $(this).datepicker({ dateFormat: 'dd/mm/yy' });
                }
            });

        var courseDescriptionQuill;

        $('#update-course-modal').on('shown.bs.modal', function() {
            if (!courseDescriptionQuill) {
                courseDescriptionQuill = new Quill('#update-course-description-editor', {
                    theme: 'snow',
                    placeholder: 'Enter course description...',
                    modules: {
                        toolbar: [
                            [{ 'header': [1, 2, 3, false] }],
                            ['bold', 'italic', 'underline', 'strike'],
                            [{ 'color': [] }, { 'background': [] }],
                            [{ 'align': [] }],
                            [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                            [{ 'indent': '-1'}, { 'indent': '+1' }],
                            ['link', 'image'],
                            ['clean']
                        ]
                    }
                });
            }
        });

        var createCourseQuill = new Quill('#website-course-description-editor', {
            theme: 'snow',
            placeholder: 'Enter course description...',
            modules: {
                toolbar: [
                    [{ 'header': [1, 2, 3, false] }],
                    ['bold', 'italic', 'underline', 'strike'],
                    [{ 'color': [] }, { 'background': [] }],
                    [{ 'align': [] }],
                    [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                    [{ 'indent': '-1'}, { 'indent': '+1' }],
                    ['link', 'image'],
                    ['clean']
                ]
            }
        });

        // Add Course — Programme Details Quill editors
        var addProgrammeOverviewQuill = new Quill('#add-programme-overview-editor', {
            theme: 'snow', placeholder: 'Enter programme overview...',
            modules: { toolbar: [ [{ 'header': [1, 2, 3, false] }], ['bold', 'italic', 'underline', 'strike'], [{ 'color': [] }, { 'background': [] }], [{ 'align': [] }], [{ 'list': 'ordered'}, { 'list': 'bullet' }], ['link', 'clean'] ] }
        });
        var addProgrammeObjectivesQuill = new Quill('#add-programme-objectives-editor', {
            theme: 'snow', placeholder: 'Enter programme objectives...',
            modules: { toolbar: [ [{ 'header': [1, 2, 3, false] }], ['bold', 'italic', 'underline', 'strike'], [{ 'color': [] }, { 'background': [] }], [{ 'align': [] }], [{ 'list': 'ordered'}, { 'list': 'bullet' }], ['link', 'clean'] ] }
        });
        var addLearningOutcomesQuill = new Quill('#add-learning-outcomes-editor', {
            theme: 'snow', placeholder: 'Enter learning outcomes...',
            modules: { toolbar: [ [{ 'header': [1, 2, 3, false] }], ['bold', 'italic', 'underline', 'strike'], [{ 'color': [] }, { 'background': [] }], [{ 'align': [] }], [{ 'list': 'ordered'}, { 'list': 'bullet' }], ['link', 'clean'] ] }
        });
        var addCareerOpportunitiesQuill = new Quill('#add-career-opportunities-editor', {
            theme: 'snow', placeholder: 'Enter career opportunities...',
            modules: { toolbar: [ [{ 'header': [1, 2, 3, false] }], ['bold', 'italic', 'underline', 'strike'], [{ 'color': [] }, { 'background': [] }], [{ 'align': [] }], [{ 'list': 'ordered'}, { 'list': 'bullet' }], ['link', 'clean'] ] }
        });
        var addEmploymentSectorsQuill = new Quill('#add-employment-sectors-editor', {
            theme: 'snow', placeholder: 'Enter employment sectors...',
            modules: { toolbar: [ [{ 'header': [1, 2, 3, false] }], ['bold', 'italic', 'underline', 'strike'], [{ 'color': [] }, { 'background': [] }], [{ 'align': [] }], [{ 'list': 'ordered'}, { 'list': 'bullet' }], ['link', 'clean'] ] }
        });

        window.careerPathQuill = new Quill('#career-path-content-editor', {
            theme: 'snow',
            placeholder: 'Enter career path content...',
            modules: {
                toolbar: [
                    [{ 'header': [1, 2, 3, false] }],
                    ['bold', 'italic', 'underline', 'strike'],
                    [{ 'color': [] }, { 'background': [] }],
                    [{ 'align': [] }],
                    [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                    [{ 'indent': '-1'}, { 'indent': '+1' }],
                    ['link', 'image'],
                    ['clean']
                ]
            }
        });

        window.updateCareerPathQuill;

        $('#update-career-path-modal').on('shown.bs.modal', function() {
            if (!window.updateCareerPathQuill) {
                window.updateCareerPathQuill = new Quill('#update-career-path-content-editor', {
                    theme: 'snow',
                    placeholder: 'Enter career path content...',
                    modules: {
                        toolbar: [
                            [{ 'header': [1, 2, 3, false] }],
                            ['bold', 'italic', 'underline', 'strike'],
                            [{ 'color': [] }, { 'background': [] }],
                            [{ 'align': [] }],
                            [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                            [{ 'indent': '-1'}, { 'indent': '+1' }],
                            ['link', 'image'],
                            ['clean']
                        ]
                    }
                });
            }
        });

        window.ahaEdgeQuill = new Quill('#aha-edge-content-editor', {
            theme: 'snow',
            placeholder: 'Enter AHA Edge content...',
            modules: {
                toolbar: [
                    [{ 'header': [1, 2, 3, false] }],
                    ['bold', 'italic', 'underline', 'strike'],
                    [{ 'color': [] }, { 'background': [] }],
                    [{ 'align': [] }],
                    [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                    [{ 'indent': '-1'}, { 'indent': '+1' }],
                    ['link', 'image'],
                    ['clean']
                ]
            }
        });

        window.updateAhaEdgeQuill;

        // (prefillAhaEdgeModal now lives at top-level scope; see file top.)

        $('#update-aha-edge-modal').on('shown.bs.modal', function() {
            if (!window.updateAhaEdgeQuill) {
                window.updateAhaEdgeQuill = new Quill('#update-aha-edge-content-editor', {
                    theme: 'snow',
                    placeholder: 'Enter AHA Edge content...',
                    modules: {
                        toolbar: [
                            [{ 'header': [1, 2, 3, false] }],
                            ['bold', 'italic', 'underline', 'strike'],
                            [{ 'color': [] }, { 'background': [] }],
                            [{ 'align': [] }],
                            [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                            [{ 'indent': '-1'}, { 'indent': '+1' }],
                            ['link', 'image'],
                            ['clean']
                        ]
                    }
                });
            }
            // Re-apply the prefilled values now that the Quill editor is
            // guaranteed to exist (fixes the content field staying empty on
            // the first open due to the editor being created after the click).
            prefillAhaEdgeModal();
        });

        var blogContentQuill = new Quill('#website-blog-content-editor', {
            theme: 'snow',
            placeholder: 'Enter blog content...',
            modules: {
                toolbar: [
                    [{ 'header': [1, 2, 3, false] }],
                    ['bold', 'italic', 'underline', 'strike'],
                    [{ 'color': [] }, { 'background': [] }],
                    [{ 'align': [] }],
                    [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                    [{ 'indent': '-1'}, { 'indent': '+1' }],
                    ['link', 'image'],
                    ['clean']
                ]
            }
        });

        var updateBlogQuill;

        $('#update-blog-modal').on('shown.bs.modal', function() {
            if (!updateBlogQuill) {
                updateBlogQuill = new Quill('#update-blog-modal-content-editor', {
                    theme: 'snow',
                    placeholder: 'Enter blog content...',
                    modules: {
                        toolbar: [
                            [{ 'header': [1, 2, 3, false] }],
                            ['bold', 'italic', 'underline', 'strike'],
                            [{ 'color': [] }, { 'background': [] }],
                            [{ 'align': [] }],
                            [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                            [{ 'indent': '-1'}, { 'indent': '+1' }],
                            ['link', 'image'],
                            ['clean']
                        ]
                    }
                });
            }
        });

        let logoutMessage = "{{ session('adminLoginSuccess') }}";
        if (logoutMessage) {
            let toastElement = new bootstrap.Toast(document.getElementById('login-toast'));
            toastElement.show();
        }

        $('.admin-navigation').on('click', '.nav-item', function() {
            $(this).removeClass('admin-nav-item').addClass('admin-nav-item-active');
            $(this).siblings().removeClass('admin-nav-item-active').addClass('admin-nav-item');
        });

        $('#home-navsubmenu, #about-navsubmenu, #academics-navsubmenu, #students-navsubmenu, #institutes-navsubmenu, #old-students-navsubmenu, #student-22-26-navsubmenu, #passout-students-navsubmenu, #wallet-navsubmenu, #audit-log-navsubmenu, #academics-old-navsubmenu, #academics-22-26-navsubmenu').hide();

        function Shownavsubmenubar(navMenu, navsubmenuBar) {
            $(navMenu).on('click', function() {
                // fadeToggle instead of the jQuery UI slide: slide animates `left`
                // which fights the fixed/centered position of the submenu panels.
                $(navsubmenuBar).fadeToggle(200).siblings().hide();
            });
        }

        Shownavsubmenubar('#home-nav', '#home-navsubmenu');
        Shownavsubmenubar('#about-nav', '#about-navsubmenu');
        Shownavsubmenubar('#academics-nav', '#academics-navsubmenu');
        Shownavsubmenubar('#academics-old-nav', '#academics-old-navsubmenu');
        Shownavsubmenubar('#academics-22-26-nav', '#academics-22-26-navsubmenu');
        Shownavsubmenubar('#students-nav', '#students-navsubmenu');
        Shownavsubmenubar('#old-students-nav', '#old-students-navsubmenu');
        Shownavsubmenubar('#student-22-26-nav', '#student-22-26-navsubmenu');
        Shownavsubmenubar('#institutes-nav', '#institutes-navsubmenu');
        Shownavsubmenubar('#passout-students-nav', '#passout-students-navsubmenu');
        Shownavsubmenubar('#wallet-nav', '#wallet-navsubmenu');
        Shownavsubmenubar('#audit-log-nav', '#audit-log-navsubmenu');

        function Hideonclick(navsubmenuName) {
            $(navsubmenuName).on('click', '.list-group-item', function() {
                $(navsubmenuName).hide();
            });
        }

        Hideonclick('#home-navsubmenu');
        Hideonclick('#passout-students-navsubmenu');
        Hideonclick('#wallet-navsubmenu');
        Hideonclick('#audit-log-navsubmenu');
        Hideonclick('#academics-old-navsubmenu');
        Hideonclick('#academics-22-26-navsubmenu');
        Hideonclick('#student-22-26-navsubmenu');

        $('#dashboard #admin-submenus .list-group-item').on('mouseover', function() {
            $(this).css({
                'margin-left': '4px',
                'transition': '0.5s ease'
            });
        });
        $('#dashboard #admin-submenus .list-group-item').on('mouseleave', function() {
            $(this).css({
                'margin-left': '0px',
                'transition': '0.5s ease'
            });
        });

        $('#dashboard .col-md-10 .all-details .dashboard-view-data').siblings().hide();

        function Viewdashboarddata(AdminNavsubmenuclass, Admincontentview) {
            $(AdminNavsubmenuclass).on('click', function() {
                $('#dashboard .col-md-10 .all-details').find(Admincontentview).siblings().hide();
                $('#dashboard .col-md-10 .all-details').find(Admincontentview).show();
            });
        }

        // ─── ELIGIBILITY CRUD ──────────────────────────────────────────
        // ADD eligibility
        $(document).off('submit', '#add-eligibility-admin').on('submit', '#add-eligibility-admin', function(e) {
            e.preventDefault();
            var $form = $(this);
            var btn = $form.find('button[type="submit"]');
            btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span>');
            $.ajax({
                url: "{{ route('add-eligibility') }}", method: 'POST', data: $form.serialize(),
                success: function(r) {
                    $form.find('.result-eligibility-add').html('<div class="alert alert-success fze alert-dismissible fade show"><strong>' + r.message + '</strong><button type="button" class="btn-close shadow-none" data-bs-dismiss="alert"></button></div>');
                    $form[0].reset();
                    loadEligibilityTable();
                    setTimeout(function(){ $form.find('.alert').alert('close'); }, 3000);
                },
                error: function(xhr) {
                    var msg = 'Something went wrong.';
                    if (xhr.responseJSON && xhr.responseJSON.errors) msg = Object.values(xhr.responseJSON.errors).flat().join('<br>');
                    else if (xhr.responseJSON && xhr.responseJSON.message) msg = xhr.responseJSON.message;
                    $form.find('.result-eligibility-add').html('<div class="alert alert-danger fze alert-dismissible fade show"><strong>' + msg + '</strong><button type="button" class="btn-close shadow-none" data-bs-dismiss="alert"></button></div>');
                },
                complete: function() { btn.prop('disabled', false).html('<i class="bi bi-plus-circle me-1"></i> Add Eligibility'); }
            });
        });

        // ── Dynamic eligibility levels (populated from DB) ────────────
        var eligibilityLevels = @json(\App\Models\Eligibility::pluck('qualification_level', 'name'));

        // VIEW eligibility table
        function loadEligibilityTable() {
            $.ajax({
                url: "{{ route('fetch-eligibility') }}", method: 'POST', data: { _token: '{{ csrf_token() }}' },
                success: function(r) {
                    $('#view-eligibility-table').empty();
                    if (r.status == 200 && r.data.length) {
                        $.each(r.data, function(i, v) {
                            $('#view-eligibility-table').append(`
                                <tr>
                                    <th scope="row" class="text-capitalize main-font fze text-start">${i+1}</th>
                                    <td class="text-capitalize main-font fze text-center">${v.name}</td>
                                    <td class="text-capitalize main-font fze text-center">Level ${v.qualification_level || 1}</td>
                                    <td class="text-capitalize main-font fze text-center">
                                        <button class="btn btn-primary shadow-none border-0 fze edit-eligibility-btn me-1" data-bs-toggle="modal" data-bs-target="#edit-eligibility" data-id="${v.id}" data-name="${v.name}" data-level="${v.qualification_level || 1}"><i class="fa-solid fa-pen-to-square"></i></button>
                                        <button class="btn btn-danger shadow-none border-0 fze delete-eligibility-btn" data-id="${v.id}"><i class="fa-solid fa-trash"></i></button>
                                    </td>
                                </tr>`);
                        });
                    } else {
                        $('#view-eligibility-table').html('<tr><td colspan="4" class="text-capitalize main-font fze text-center">No eligibility records found.</td></tr>');
                    }
                }
            });
        }
        $(document).off('click', '.nav-academics-view-eligibility').on('click', '.nav-academics-view-eligibility', function() {
            loadEligibilityTable();
        });

        // EDIT eligibility: open modal
        $(document).off('click', '.edit-eligibility-btn').on('click', '.edit-eligibility-btn', function() {
            var btn = $(this);
            $('#eligibility-id').val(btn.data('id'));
            $('#eligibility-edit-name').val(btn.data('name'));
            $('#eligibility-edit-level').val(btn.data('level'));
        });

        // EDIT eligibility: submit
        $(document).off('submit', '#edit-eligibility-form').on('submit', '#edit-eligibility-form', function(e) {
            e.preventDefault();
            var $form = $(this);
            $.ajax({
                url: "{{ route('update-eligibility') }}", method: 'PATCH', data: $form.serialize(),
                success: function(r) {
                    if (r.status == 200) {
                        $('#edit-eligibility').modal('hide');
                        loadEligibilityTable();
                    }
                },
                error: function(xhr) {
                    var msg = 'Something went wrong.';
                    if (xhr.responseJSON && xhr.responseJSON.errors) msg = Object.values(xhr.responseJSON.errors).flat().join('<br>');
                    else if (xhr.responseJSON && xhr.responseJSON.message) msg = xhr.responseJSON.message;
                    $form.find('.result-eligibility-edit').html('<div class="alert alert-danger fze alert-dismissible fade show"><strong>' + msg + '</strong><button type="button" class="btn-close shadow-none" data-bs-dismiss="alert"></button></div>');
                }
            });
        });

        // DELETE eligibility
        $(document).off('click', '.delete-eligibility-btn').on('click', '.delete-eligibility-btn', function() {
            if (!confirm('Delete this eligibility record?')) return;
            var id = $(this).data('id');
            $.ajax({
                url: "{{ route('delete-eligibility') }}", method: 'DELETE',
                data: { id: id, _token: '{{ csrf_token() }}' },
                success: function(r) {
                    if (r.status == 200) loadEligibilityTable();
                }
            });
        });

        const navItems = [{
                nav: '#dasboard-nav',
                view: '.dashboard-view-data'
            },
            {
                nav: '.nav-landing-content',
                view: '.landing-content-view-data'
            },
            {
                nav: '.nav-campus-images-content',
                view: '.campus-images-content-view-data'
            },
            {
                nav: '.nav-notices-content',
                view: '.notices-content-view-data'
            },
            {
                nav: '.nav-latest-news-content',
                view: '.latest-news-view-data'
            },
            {
                nav: '.nav-courses-content',
                view: '.courses-content-view-data'
            },
            {
                nav: '.nav-youtube-videos-content',
                view: '.youtube-videos-content-view-data'
            },
            {
                nav: '.nav-placement-partners-content',
                view: '.placement-partners-content-view-data'
            },
            {
                nav: '.nav-membership-images-content',
                view: '.membership-images-content-view-data'
            },
            {
                nav: '.nav-testimonials-content',
                view: '.testimonials-content-view-data'
            },
            {
                nav: '.nav-career-path-content',
                view: '.career-path-content-view-data'
            },
            {
                nav: '.nav-admin-info',
                view: '.admin-info-view-data'
            },
            {
                nav: '.nav-aha-edge-content',
                view: '.aha-edge-content-view-data'
            },
            {
                nav: '.nav-blogs-content',
                view: '.blogs-content-view-data'
            },
            {
                nav: '.nav-landing-statistics',
                view: '.landing-statistics-view-data'
            },
            {
                nav: '.nav-bank-details-content',
                view: '.bank-details-view-data'
            },
            {
                nav: '.nav-online-application',
                view: '.online-application-view-data'
            },
            {
                nav: '.nav-online-admission-pending',
                view: '.nav-online-admission-pending-view'
            },
            {
                nav: '.nav-academics-add-course',
                view: '.course-add-view'
            },
            {
                nav: '.nav-academics-add-department',
                view: '.department-add-view'
            },
            {
                nav: '.nav-academics-add-syllabus',
                view: '.add-syllabus-view'
            },
            {
                nav: '.nav-institute-add',
                view: '.nav-institute-add-view'
            },
            {
                nav: '.nav-institute-view',
                view: '.nav-institute-view-view'
            },
            {
                nav: '.nav-academics-view-course',
                view: '.view-admin-courses'
            },
            {
                nav: '.nav-academics-view-syllabus',
                view: '.view-admin-syllabus'
            },
            {
                nav: '.nav-academics-add-eligibility',
                view: '.add-eligibility-view'
            },
            {
                nav: '.nav-academics-view-eligibility',
                view: '.view-eligibility-view'
            },
            {
                nav: '.nav-academics-timetable',
                view: '.academics-timetable-view-data'
            },
            {
                nav: '.nav-academics-session',
                view: '.academics-session-view-data'
            },
            {
                nav: '.nav-academics-occupied',
                view: '.academics-occupied-view-data'
            },
            {
                nav: '.nav-academics-datesheet',
                view: '.academics-datesheet-view-data'
            },
            {
                nav: '.nav-academics-exam-held',
                view: '.academics-examheld-view-data'
            },
            {
                nav: '.nav-academics-university-courses',
                view: '.academics-university-courses-view-data'
            },
            {
                nav: '.nav-academics-old-add-department',
                view: '.academics-old-department-add-view'
            },
            {
                nav: '.nav-academics-old-add-course',
                view: '.academics-old-course-add-view'
            },
            {
                nav: '.nav-academics-old-view-course',
                view: '.academics-old-view-course-view'
            },
            {
                nav: '.nav-academics-old-timetable',
                view: '.academics-old-batch-schedule-view'
            },
            {
                nav: '.nav-academics-old-session',
                view: '.academics-old-session-view'
            },
            {
                nav: '.nav-academics-old-occupied',
                view: '.academics-old-occupied-view'
            },
            {
                nav: '.nav-academics-old-exam-held',
                view: '.academics-old-exam-held-view'
            },
            {
                nav: '.nav-academics-old-center-fee-add',
                view: '.academics-old-center-fee-add-view'
            },
            {
                nav: '.nav-academics-old-center-fee-view',
                view: '.academics-old-center-fee-view-view'
            },
            {
                nav: '.nav-academics-22-26-add-department',
                view: '.academics-22-26-department-add-view'
            },
            {
                nav: '.nav-academics-22-26-add-course',
                view: '.academics-22-26-course-add-view'
            },
            {
                nav: '.nav-academics-22-26-view-course',
                view: '.academics-22-26-view-course-view'
            },
            {
                nav: '.nav-academics-22-26-timetable',
                view: '.academics-22-26-batch-schedule-view'
            },
            {
                nav: '.nav-academics-22-26-session',
                view: '.academics-22-26-session-view'
            },
            {
                nav: '.nav-academics-22-26-occupied',
                view: '.academics-22-26-occupied-view'
            },
            {
                nav: '.nav-academics-22-26-exam-held',
                view: '.academics-22-26-exam-held-view'
            },
            {
                nav: '.nav-academics-22-26-center-fee-add',
                view: '.academics-22-26-center-fee-add-view'
            },
            {
                nav: '.nav-academics-22-26-center-fee-view',
                view: '.academics-22-26-center-fee-view-view'
            },
            {
                nav: '.nav-wallet-overview',
                view: '.wallet-overview-view-data'
            },
            {
                nav: '.nav-wallet-pending',
                view: '.wallet-pending-requests-view-data'
            },
            {
                nav: '.nav-admin-consolidated-marksheet',
                view: '.nav-admin-consolidated-marksheet-view'
            },
            {
                nav: '.nav-admin-migration-card',
                view: '.nav-admin-migration-card-view'
            },
            {
                nav: '.nav-admin-transcript-card',
                view: '.nav-admin-transcript-card-view'
            },
            {
                nav: '.nav-add-sign',
                view: '.nav-add-sign-view'
            },
            {
                nav: '.nav-online-admission-approved',
                view: '.nav-online-admission-approved-view'
            },
            {
                nav: '.nav-online-admission-rejected',
                view: '.nav-online-admission-rejected-view'
            },
            {
                nav: '.nav-old-students',
                view: '.nav-old-students-view'
            },
            {
                nav: '.nav-old-students-admission',
                view: '.nav-old-students-admission-view'
            },
            {
                nav: '.nav-old-departments',
                view: '.nav-old-departments-view'
            },
            {
                nav: '.nav-old-courses',
                view: '.nav-old-courses-view'
            },
            {
                nav: '.nav-old-subjects',
                view: '.nav-old-subjects-view'
            },
            {
                nav: '.nav-institute-admission-pending',
                view: '.nav-institute-admission-pending-view'
            },
            {
                nav: '.nav-institute-admission-approved',
                view: '.nav-institute-admission-approved-view'
            },
            {
                nav: '.nav-institute-admission-rejected',
                view: '.nav-institute-admission-rejected-view'
            },
            {
                nav: '.nav-institute-marksentry',
                view: '.nav-institute-marksentry-view'
            },
            {
                nav: '.nav-passout-apply',
                view: '.passout-apply-view'
            },
            {
                nav: '.nav-passout-pending',
                view: '.passout-pending-view'
            },
            {
                nav: '.nav-passout-approved',
                view: '.passout-approved-view'
            },
            {
                nav: '.nav-passout-rejected',
                view: '.passout-rejected-view'
            },
            {
                nav: '.nav-institute-center-fee-add',
                view: '.nav-institute-center-fee-add-view'
            },
            {
                nav: '.nav-institute-center-fee-view',
                view: '.nav-institute-center-fee-view-view'
            },
            {
                nav: '.nav-institute-affiliation',
                view: '.nav-institute-affiliation-view'
            },
            {
                nav: '.nav-institute-marksheet-pending',
                view: '.nav-institute-marksheet-pending-view'
            },
            {
                nav: '.nav-institute-marksheet-approved',
                view: '.nav-institute-marksheet-approved-view'
            },
            {
                nav: '.nav-admin-old-marksentry',
                view: '.nav-admin-old-marksentry-view'
            },
            {
                nav: '.nav-old-student-marksheet-pending',
                view: '.nav-old-student-marksheet-pending-view'
            },
            {
                nav: '.nav-old-student-marksheet-approved',
                view: '.nav-old-student-marksheet-approved-view'
            },
            {
                nav: '.nav-old-student-certificate',
                view: '.nav-old-student-certificate-view'
            },
            {
                nav: '.nav-institute-certificate',
                view: '.nav-institute-certificate-view'
            },
            {
                nav: '.nav-admin-renewal-management',
                view: '.admin-renewal-management-view-data'
            },
            {
                nav: '.nav-admin-renewal-certificates',
                view: '.admin-renewal-certificates-view-data'
            },
            {
                nav: '.nav-admin-institute-admit-card',
                view: '.nav-admin-institute-admit-card-view'
            },
            {
                nav: '.nav-audit-log-admin',
                view: '.audit-log-admin-view-data'
            },
            {
                nav: '.nav-audit-log-center',
                view: '.audit-log-center-view-data'
            },
            {
                nav: '.nav-old-student-admission-pending',
                view: '.nav-old-student-admission-pending-view'
            },
            {
                nav: '.nav-old-student-admission-approved',
                view: '.nav-old-student-admission-approved-view'
            },
            {
                nav: '.nav-old-student-admission-rejected',
                view: '.nav-old-student-admission-rejected-view'
            },
            {
                nav: '.nav-student-226-admission',
                view: '.nav-student-226-admission-view'
            },
            {
                nav: '.nav-student-226-syllabus',
                view: '.nav-student-226-syllabus-view'
            },
            {
                nav: '.nav-student-226-admission-pending',
                view: '.nav-student-226-admission-pending-view'
            },
            {
                nav: '.nav-student-226-admission-approved',
                view: '.nav-student-226-admission-approved-view'
            },
            {
                nav: '.nav-student-226-admission-rejected',
                view: '.nav-student-226-admission-rejected-view'
            },
            {
                nav: '.nav-admin-226-marksentry',
                view: '.nav-admin-226-marksentry-view'
            },
            {
                nav: '.nav-student-226-marksheet-pending',
                view: '.nav-student-226-marksheet-pending-view'
            },
            {
                nav: '.nav-student-226-marksheet-approved',
                view: '.nav-student-226-marksheet-approved-view'
            },
            {
                nav: '.nav-student-226-certificate',
                view: '.nav-student-226-certificate-view'
            },
            {
                nav: '#students-multiple-courses-nav',
                view: '.students-multiple-courses-view'
            }];
        navItems.forEach(item => {
            Viewdashboarddata(item.nav, item.view);
        });

        // ── Students Multiple Courses ──
        var SMC_PAGE_SIZE = 10;
        var smcRows = [];      // current fetched students (grouped by aadhaar)
        var smcPage = 1;       // current page (1-based)

        // Render the current page's slice of students (SMC_PAGE_SIZE students per
        // page). Each student occupies one block: name/aadhaar/sr-no/view cells
        // span (rowspan) across their admissions, each admission on its own row.
        function renderSMCStudents() {
            var tbody = $('#students-multiple-courses-tbody');
            tbody.empty();

            var total = smcRows.length;
            var totalPages = Math.max(1, Math.ceil(total / SMC_PAGE_SIZE));
            if (smcPage > totalPages) smcPage = totalPages;
            if (smcPage < 1) smcPage = 1;

            var start = (smcPage - 1) * SMC_PAGE_SIZE;
            var pageStudents = smcRows.slice(start, start + SMC_PAGE_SIZE);

            $.each(pageStudents, function(i, student) {
                var serial = start + i + 1; // continuous numbering across pages
                $.each(student.admissions, function(j, adm) {
                    var row = '<tr>';
                    if (j === 0) {
                        row += '<td rowspan="' + student.admissions.length + '" class="text-center main-font fze">' + serial + '</td>';
                        row += '<td rowspan="' + student.admissions.length + '" class="text-capitalize main-font fze">' + (student.name || '-') + '</td>';
                        row += '<td rowspan="' + student.admissions.length + '" class="main-font fze">' + (student.aadhaar || '-') + '</td>';
                    }
                    row += '<td class="text-center main-font fze">' + adm.sr_no + '</td>';
                    row += '<td class="text-capitalize main-font fze">' + (adm.course || '-') + '</td>';
                    row += '<td class="main-font fze">' + (adm.session || '-') + '</td>';
                    row += '<td class="text-capitalize main-font fze">' + (adm.batch || '-') + '</td>';
                    row += '<td class="text-capitalize main-font fze">' + (adm.institute || '-') + '</td>';
                    row += '<td class="text-capitalize main-font fze">' + (adm.status || '-') + '</td>';
                    if (j === 0) {
                        row += '<td rowspan="' + student.admissions.length + '" class="text-center align-middle">' +
                               '<button class="btn btn-sm btn-info fze smc-view-btn" data-index="' + (start + i) + '" title="View"><i class="bi bi-eye"></i> View</button>' +
                               '</td>';
                    }
                    row += '</tr>';
                    tbody.append(row);
                });
            });

            renderSMCPagination(total, start, pageStudents.length, totalPages);
        }

        // Build the pagination bar: "Showing X–Y of Z" + « prev, windowed page
        // numbers, next ». No-op if the container is missing.
        function renderSMCPagination(total, start, shown, totalPages) {
            var $bar = $('#students-multiple-courses-pagination');
            if (!$bar.length) return;
            if (total === 0) { $bar.empty(); return; }

            var html = '<span class="fze main-font me-3">Showing ' + (start + 1) + '–' + (start + shown) + ' of ' + total + '</span>';
            html += '<ul class="pagination pagination-sm mb-0">';
            html += '<li class="page-item ' + (smcPage === 1 ? 'disabled' : '') + '">'
                  + '<a href="javascript:void(0)" class="page-link smc-page-link" data-page="' + (smcPage - 1) + '">&laquo;</a></li>';

            var from = Math.max(1, smcPage - 3);
            var to = Math.min(totalPages, from + 6);
            from = Math.max(1, to - 6);
            for (var p = from; p <= to; p++) {
                html += '<li class="page-item ' + (p === smcPage ? 'active' : '') + '">'
                      + '<a href="javascript:void(0)" class="page-link smc-page-link" data-page="' + p + '">' + p + '</a></li>';
            }

            html += '<li class="page-item ' + (smcPage === totalPages ? 'disabled' : '') + '">'
                  + '<a href="javascript:void(0)" class="page-link smc-page-link" data-page="' + (smcPage + 1) + '">&raquo;</a></li>';
            html += '</ul>';
            $bar.html(html);
        }

        // Page navigation (delegated — the bar is re-rendered on every page change)
        $(document).on('click', '.smc-page-link', function() {
            var p = parseInt($(this).data('page'), 10);
            var totalPages = Math.max(1, Math.ceil(smcRows.length / SMC_PAGE_SIZE));
            if (isNaN(p) || p < 1 || p > totalPages || p === smcPage) return;
            smcPage = p;
            renderSMCStudents();
        });

        // View button → populate and open the details modal (data already loaded).
        // Each admission is rendered as its own full-detail card, just like the
        // admission-approved view modal.
        function smcField(d, key) {
            return (d && d[key] !== undefined && d[key] !== null && d[key] !== '') ? d[key] : '—';
        }
        $(document).on('click', '.smc-view-btn', function() {
            var idx = parseInt($(this).data('index'), 10);
            var student = smcRows[idx];
            if (!student) return;

            $('#smc-view-std-name').text(student.name || '—');
            $('#smc-view-std-aadhaar').text(student.aadhaar || '—');
            $('#smc-view-std-count').text(student.admission_count + ' Admissions');
            $('#students-multiple-courses-modal-subtitle').text(student.name + ' — ' + student.admission_count + ' Admissions');

            var container = $('#smc-view-admissions-container').empty();
            $.each(student.admissions, function(i, adm) {
                var d = adm.details || {};
                var status = adm.status || '—';
                var badgeColor = String(status).toLowerCase() === 'approved' ? '#28a745' : (String(status).toLowerCase() === 'rejected' || String(status).toLowerCase() === 'reject' ? '#dc3545' : '#ffc107');
                var typeLabel = adm.type === 'new' ? 'New Student' : (adm.type === '226' ? 'Student 22-26' : 'Old Student');

                var html = '<div class="card border-0 shadow-sm mb-3" style="background-color: white; border-radius: 10px; border-left: 4px solid #7a0202 !important;">';
                html += '<div class="card-body py-3">';
                html += '<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">';
                html += '<h6 class="fze main-font fw-bold mb-0 text-capitalize" style="color:#7a0202;"><i class="bi bi-book me-1"></i>Admission #' + adm.sr_no + ' — ' + typeLabel + '</h6>';
                html += '<span class="badge fze px-3 py-1" style="background-color:' + badgeColor + '; color:#fff;">' + status + '</span>';
                html += '</div>';

                html += '<div class="row g-2">';
                html += '<div class="col-md-4"><small class="text-muted fze main-font d-block text-capitalize">Application No</small><p class="fze main-font fw-semibold mb-0">' + smcField(d, 'application_no') + '</p></div>';
                html += '<div class="col-md-4"><small class="text-muted fze main-font d-block text-capitalize">Enrollment No</small><p class="fze main-font fw-semibold mb-0">' + smcField(d, 'enrollment_no') + '</p></div>';
                html += '<div class="col-md-4"><small class="text-muted fze main-font d-block text-capitalize">Institute</small><p class="fze main-font fw-semibold mb-0 text-capitalize">' + smcField(d, 'institute') + '</p></div>';
                html += '<div class="col-md-4"><small class="text-muted fze main-font d-block text-capitalize">Course</small><p class="fze main-font fw-semibold mb-0 text-capitalize">' + smcField(d, 'course') + '</p></div>';
                html += '<div class="col-md-4"><small class="text-muted fze main-font d-block text-capitalize">Department</small><p class="fze main-font fw-semibold mb-0 text-capitalize">' + smcField(d, 'department') + '</p></div>';
                html += '<div class="col-md-4"><small class="text-muted fze main-font d-block text-capitalize">Session</small><p class="fze main-font fw-semibold mb-0">' + smcField(d, 'session') + '</p></div>';
                html += '<div class="col-md-4"><small class="text-muted fze main-font d-block text-capitalize">Batch Month</small><p class="fze main-font fw-semibold mb-0 text-capitalize">' + smcField(d, 'batch') + '</p></div>';
                html += '<div class="col-md-4"><small class="text-muted fze main-font d-block text-capitalize">Date of Birth</small><p class="fze main-font fw-semibold mb-0">' + smcField(d, 'dob') + '</p></div>';
                html += '<div class="col-md-4"><small class="text-muted fze main-font d-block text-capitalize">Mobile</small><p class="fze main-font fw-semibold mb-0">' + smcField(d, 'mobile') + '</p></div>';
                html += '<div class="col-md-4"><small class="text-muted fze main-font d-block text-capitalize">Email</small><p class="fze main-font fw-semibold mb-0 text-truncate">' + smcField(d, 'email') + '</p></div>';
                html += '<div class="col-md-4"><small class="text-muted fze main-font d-block text-capitalize">Father\'s Name</small><p class="fze main-font fw-semibold mb-0 text-capitalize">' + smcField(d, 'father_name') + '</p></div>';
                html += '<div class="col-md-4"><small class="text-muted fze main-font d-block text-capitalize">Mother\'s Name</small><p class="fze main-font fw-semibold mb-0 text-capitalize">' + smcField(d, 'mother_name') + '</p></div>';
                html += '<div class="col-md-4"><small class="text-muted fze main-font d-block text-capitalize">Gender</small><p class="fze main-font fw-semibold mb-0 text-capitalize">' + smcField(d, 'gender') + '</p></div>';
                html += '<div class="col-md-4"><small class="text-muted fze main-font d-block text-capitalize">Religion</small><p class="fze main-font fw-semibold mb-0 text-capitalize">' + smcField(d, 'religion') + '</p></div>';
                html += '<div class="col-md-4"><small class="text-muted fze main-font d-block text-capitalize">Caste</small><p class="fze main-font fw-semibold mb-0 text-capitalize">' + smcField(d, 'caste') + '</p></div>';
                html += '<div class="col-md-4"><small class="text-muted fze main-font d-block text-capitalize">Blood Group</small><p class="fze main-font fw-semibold mb-0">' + smcField(d, 'blood_group') + '</p></div>';
                html += '<div class="col-md-4"><small class="text-muted fze main-font d-block text-capitalize">Nationality</small><p class="fze main-font fw-semibold mb-0 text-capitalize">' + smcField(d, 'nationality') + '</p></div>';
                html += '<div class="col-md-4"><small class="text-muted fze main-font d-block text-capitalize">Physically Challenged</small><p class="fze main-font fw-semibold mb-0 text-capitalize">' + smcField(d, 'physically_challenged') + '</p></div>';
                html += '<div class="col-12"><small class="text-muted fze main-font d-block text-capitalize">Address</small><p class="fze main-font fw-semibold mb-0 text-capitalize">' + smcField(d, 'address') + '</p></div>';
                html += '</div>';
                html += '</div>';
                html += '</div>';

                container.append(html);
            });

            $('#studentsMultipleCoursesViewModal').modal('show');
        });

        function loadStudentsMultipleCourses() {
            var tbody = $('#students-multiple-courses-tbody');
            tbody.html('<tr><td colspan="10" class="text-center fze text-muted py-3"><i class="bi bi-hourglass-split me-2"></i>Loading...</td></tr>');
            $.ajax({
                url: "{{ route('admin-students-multiple-courses') }}",
                method: 'GET',
                success: function(r) {
                    if (r.status == 200 && r.data && r.data.length) {
                        smcRows = r.data;
                        smcPage = 1;
                        renderSMCStudents();
                    } else {
                        smcRows = [];
                        tbody.html('<tr><td colspan="10" class="text-center fze text-muted py-3">No students found with multiple courses.</td></tr>');
                        $('#students-multiple-courses-pagination').empty();
                    }
                },
                error: function(xhr) {
                    tbody.html('<tr><td colspan="10" class="text-center fze text-danger py-3">Something went wrong while loading data.</td></tr>');
                    $('#students-multiple-courses-pagination').empty();
                }
            });
        }
        $(document).off('click', '#students-multiple-courses-nav').on('click', '#students-multiple-courses-nav', function() {
            loadStudentsMultipleCourses();
        });

        // ── Audit Log: load, filter, pagination ──
        var auditLogAdminUrl = '/admin/audit-log/admin';
        var auditLogCenterUrl = '/admin/audit-log/center';

        function loadAuditLogAdmin() {
            // Save filter state before AJAX so we can restore after pagination
            var savedFilters = {};
            $('#audit-log-admin-filters .audit-log-filter').each(function() {
                savedFilters[$(this).data('filter')] = $(this).val();
            });
            var params = {};
            $.each(savedFilters, function(key, val) {
                if (val) params[key] = val;
            });
            $('.audit-log-admin-view-data').html('<p class="text-center fze py-4"><i class="bi bi-hourglass-split me-2"></i>Loading...</p>');
            $.get(auditLogAdminUrl, params, function(data) {
                $('.audit-log-admin-view-data').html(data);
                // Restore filter inputs after content reload (pagination may have reset them)
                $('#audit-log-admin-filters .audit-log-filter').each(function() {
                    var key = $(this).data('filter');
                    if (savedFilters[key] !== undefined) {
                        $(this).val(savedFilters[key]);
                    }
                });
            }).fail(function() {
                $('.audit-log-admin-view-data').html('<p class="text-center text-danger fze py-4"><i class="bi bi-exclamation-triangle me-2"></i>Failed to load audit logs.</p>');
            });
        }

        function loadAuditLogCenter() {
            var savedFilters = {};
            $('#audit-log-center-filters .audit-log-filter-c').each(function() {
                savedFilters[$(this).data('filter')] = $(this).val();
            });
            var params = {};
            $.each(savedFilters, function(key, val) {
                if (val) params[key] = val;
            });
            $('.audit-log-center-view-data').html('<p class="text-center fze py-4"><i class="bi bi-hourglass-split me-2"></i>Loading...</p>');
            $.get(auditLogCenterUrl, params, function(data) {
                $('.audit-log-center-view-data').html(data);
                $('#audit-log-center-filters .audit-log-filter-c').each(function() {
                    var key = $(this).data('filter');
                    if (savedFilters[key] !== undefined) {
                        $(this).val(savedFilters[key]);
                    }
                });
            }).fail(function() {
                $('.audit-log-center-view-data').html('<p class="text-center text-danger fze py-4"><i class="bi bi-exclamation-triangle me-2"></i>Failed to load audit logs.</p>');
            });
        }

        // Nav clicks
        $(document).on('click', '.nav-audit-log-admin', function() {
            loadAuditLogAdmin();
        });

        $(document).on('click', '.nav-audit-log-center', function() {
            loadAuditLogCenter();
        });

        // Filter change → reload
        $(document).on('change keyup', '.audit-log-filter', function() {
            loadAuditLogAdmin();
        });
        $(document).on('change keyup', '.audit-log-filter-c', function() {
            loadAuditLogCenter();
        });

        // Pagination link click → load via AJAX (preserve filter values)
        $(document).on('click', '.audit-log-admin-view-data .pagination-links a, .audit-log-center-view-data .pagination-links a', function(e) {
            e.preventDefault();
            var url = $(this).attr('href');
            var container = $(this).closest('.audit-log-admin-view-data, .audit-log-center-view-data');
            // Save current filter values
            var saved = {};
            container.find('[class*="audit-log-filter"]').each(function() {
                saved[$(this).data('filter')] = $(this).val();
            });
            container.html('<p class="text-center fze py-4"><i class="bi bi-hourglass-split me-2"></i>Loading...</p>');
            $.get(url, function(data) {
                container.html(data);
                // Restore filter values after content reload
                container.find('[class*="audit-log-filter"]').each(function() {
                    var key = $(this).data('filter');
                    if (saved[key] !== undefined) $(this).val(saved[key]);
                });
            }).fail(function() {
                container.html('<p class="text-center text-danger fze py-4"><i class="bi bi-exclamation-triangle me-2"></i>Failed to load.</p>');
            });
        });
                                // ========== ADMIT CARD (Institute Section) ==========
        // Department → Course cascade filter
        $('#admit-card-dept-filter').on('change', function() {
            const dept = $(this).val();
            const courseSelect = $('#admit-card-course-filter');
            courseSelect.prop('disabled', true).html('<option value="">Loading...</option>');
            if (!dept) {
                courseSelect.html('<option value="">-- Select Department First --</option>');
                loadAdmitCards();
                return;
            }
            $.post('{{ route("course-fetch") }}', { _token: '{{ csrf_token() }}', department: dept }, function(res) {
                let html = '<option value="">-- All Courses --</option>';
                if (res.course && res.course.length > 0) {
                    res.course.forEach(function(c) {
                        html += '<option value="' + c.academic_course_name + '">' + c.academic_course_name + '</option>';
                    });
                } else {
                    html = '<option value="">-- No Courses Found --</option>';
                }
                courseSelect.html(html).prop('disabled', false);
                // Reset downstream filters
                $('#admit-card-session-filter').prop('disabled', true).html('<option value="">-- Select Course First --</option>');
                $('#admit-card-year-filter').prop('disabled', true).html('<option value="">-- Select Session First --</option>');
                $('#admit-card-batch-filter').prop('disabled', true).html('<option value="">-- Select Year/Semester First --</option>');
                loadAdmitCards();
            }).fail(function() {
                courseSelect.html('<option value="">-- Error Loading --</option>').prop('disabled', false);
            });
        });

        // Course → Session cascade
        $('#admit-card-course-filter').on('change', function() {
            const course = $(this).val();
            const dept = $('#admit-card-dept-filter').val();
            const sessionSelect = $('#admit-card-session-filter');
            if (!course) {
                sessionSelect.prop('disabled', true).html('<option value="">-- Select Course First --</option>');
                $('#admit-card-year-filter').prop('disabled', true).html('<option value="">-- Select Session First --</option>');
                $('#admit-card-batch-filter').prop('disabled', true).html('<option value="">-- Select Year/Semester First --</option>');
                loadAdmitCards();
                return;
            }
            sessionSelect.prop('disabled', true).html('<option value="">Loading...</option>');
            $.get('{{ route("admin-admit-cards-sessions") }}', { course: course }, function(res) {
                let html = '<option value="">-- All Sessions --</option>';
                if (res.sessions && res.sessions.length > 0) {
                    res.sessions.forEach(function(s) {
                        html += '<option value="' + s + '">' + s + '</option>';
                    });
                } else {
                    html = '<option value="">-- No Sessions Found --</option>';
                }
                sessionSelect.html(html).prop('disabled', false);
                // Reset downstream
                $('#admit-card-year-filter').prop('disabled', true).html('<option value="">-- Select Session First --</option>');
                $('#admit-card-batch-filter').prop('disabled', true).html('<option value="">-- Select Year/Semester First --</option>');
                loadAdmitCards();
            }).fail(function() {
                sessionSelect.html('<option value="">-- Error Loading --</option>').prop('disabled', false);
            });
        });

        // Session → Year/Semester cascade
        $('#admit-card-session-filter').on('change', function() {
            const session = $(this).val();
            const course = $('#admit-card-course-filter').val();
            const yearSelect = $('#admit-card-year-filter');
            if (!session) {
                yearSelect.prop('disabled', true).html('<option value="">-- Select Session First --</option>');
                $('#admit-card-batch-filter').prop('disabled', true).html('<option value="">-- Select Year/Semester First --</option>');
                loadAdmitCards();
                return;
            }
            yearSelect.prop('disabled', true).html('<option value="">Loading...</option>');
            $.get('{{ route("admin-admit-cards-years-sems") }}', { course: course, session: session }, function(res) {
                let html = '<option value="">-- All Year/Semester --</option>';
                if (res.options && res.options.length > 0) {
                    res.options.forEach(function(o) {
                        html += '<option value="' + o.label + '" data-year="' + (o.year || '') + '" data-semester="' + (o.semester || '') + '">' + o.label + '</option>';
                    });
                } else {
                    html = '<option value="">-- No Year/Semester Found --</option>';
                }
                yearSelect.html(html).prop('disabled', false);
                // Reset batch
                $('#admit-card-batch-filter').prop('disabled', true).html('<option value="">-- Select Year/Semester First --</option>');
                loadAdmitCards();
            }).fail(function() {
                yearSelect.html('<option value="">-- Error Loading --</option>').prop('disabled', false);
            });
        });

        // Year/Semester → Batch cascade
        $('#admit-card-year-filter').on('change', function() {
            const session = $('#admit-card-session-filter').val();
            const course = $('#admit-card-course-filter').val();
            const year = $(this).find(':selected').data('year') || '';
            const batchSelect = $('#admit-card-batch-filter');
            if (!session) {
                batchSelect.prop('disabled', true).html('<option value="">-- Select Session First --</option>');
                loadAdmitCards();
                return;
            }
            batchSelect.prop('disabled', true).html('<option value="">Loading...</option>');
            $.get('{{ route("admin-admit-cards-batches") }}', { course: course, session: session, year: year }, function(res) {
                let html = '<option value="">-- All Batches --</option>';
                if (res.batches && res.batches.length > 0) {
                    res.batches.forEach(function(b) {
                        html += '<option value="' + b + '">' + b + '</option>';
                    });
                } else {
                    html = '<option value="">-- No Batches Found --</option>';
                }
                batchSelect.html(html).prop('disabled', false);
                loadAdmitCards();
            }).fail(function() {
                batchSelect.html('<option value="">-- Error Loading --</option>').prop('disabled', false);
            });
        });

        function loadAdmitCards() {
            const department = $('#admit-card-dept-filter').val();
            const course = $('#admit-card-course-filter').val();
            const session = $('#admit-card-session-filter').val();
            const batch = $('#admit-card-batch-filter').val();
            const institute = $('#admit-card-institute-filter').val();
            const search = $('#admit-card-search-input').val();

            // Do not load until dept, course, and session are all selected
            if (!department || !course || !session) {
                $('#admit-card-tbody').html('<tr><td colspan="10" class="text-center fze text-muted py-4"><i class="bi bi-info-circle me-2"></i>Select department, course, and session to load admit cards.</td></tr>');
                $('#admit-card-approve-all-btn').prop('disabled', true);
                return;
            }
            const year = $('#admit-card-year-filter').find(':selected').data('year') || '';
            const semester = $('#admit-card-year-filter').find(':selected').data('semester') || '';

            $('#admit-card-tbody').html('<tr><td colspan="10" class="text-center fze py-3"><div class="spinner-border spinner-border-sm text-primary me-2"></div>Loading...</td></tr>');
            $('#admit-card-empty').hide();

            $.ajax({
                url: '{{ route("admin-admit-cards") }}',
                type: 'GET',
                data: { session, batch, institute, search, department, course, year, semester },
                success: function(res) {
                    const tbody = $('#admit-card-tbody');
                    tbody.empty();

                    if (!res.has_datesheets) {
                        tbody.html('<tr><td colspan="6" class="text-center fze text-warning py-4"><i class="bi bi-exclamation-triangle me-2"></i>' + (res.message || 'No datesheets found.') + '</td></tr>');
                        $('#admit-card-approve-all-btn').prop('disabled', true);
                        return;
                    }

                    const students = res.data && res.data.data ? res.data.data : [];
                    if (students.length === 0) {
                        tbody.html('<tr><td colspan="6" class="text-center fze text-muted py-4"><i class="bi bi-info-circle me-2"></i>No approved students found for the selected criteria.</td></tr>');
                        $('#admit-card-approve-all-btn').prop('disabled', true);
                        return;
                    }

                    $('#admit-card-approve-all-btn').prop('disabled', false);
                    let html = '';
                    students.forEach(function(student, i) {
                        const acStatus = student.admit_card_status;
                        const statusBadge = acStatus === 'approved' ? '<span class="badge bg-success">Approved</span>' :
                            acStatus === 'hold' ? '<span class="badge bg-warning text-dark">Hold</span>' :
                            acStatus === 'pending' ? '<span class="badge bg-secondary">Pending</span>' :
                            '<span class="badge bg-light text-muted">Not Generated</span>';
                        const holdBtn = acStatus === 'hold'
                            ? '<button class="btn btn-sm btn-outline-success shadow-none fze admit-card-unhold-btn" data-id="' + student.admit_card_id + '"><i class="bi bi-unlock me-1"></i>Unhold</button>'
                            : (acStatus ? '<button class="btn btn-sm btn-outline-warning shadow-none fze admit-card-hold-btn" data-id="' + student.admit_card_id + '"><i class="bi bi-lock me-1"></i>Hold</button>' : '<span class="text-muted fze small">&mdash;</span>');
                        const viewBtn = acStatus === 'approved'
                            ? '<button class="btn btn-sm btn-outline-primary shadow-none fze admit-card-view-btn" data-student="' + student.id + '" data-card="' + student.admit_card_id + '"><i class="bi bi-eye me-1"></i>View</button>'
                            : '<span class="text-muted fze small">&mdash;</span>';
                        var name = (student.applicant_first_name || '') + ' ' + (student.applicant_last_name || '');
                        html += '<tr>' +
                            '<td class="text-center fze">' + (i + 1) + '</td>' +
                            '<td class="fze text-capitalize">' + (name.trim() || '&mdash;') + '</td>' +
                            '<td class="fze">' + (student.applicant_enrollment_no || '&mdash;') + '</td>' +
                            '<td class="fze fw-bold" style="color:#7a0202;">' + (student.admit_card_roll_no || student.roll_no || '&mdash;') + '</td>' +
                            '<td class="fze text-capitalize">' + (student.institute_name || '&mdash;') + '</td>' +
                            '<td class="fze">' + (student.applicant_course_session || '&mdash;') + '</td>' +
                            '<td class="fze text-center">' + (student.applicant_course_month || '&mdash;') + '</td>' +
                            '<td class="fze text-center">' + statusBadge + '</td>' +
                            '<td class="fze text-center">' + holdBtn + '</td>' +
                            '<td class="fze text-center">' + viewBtn + '</td>' +
                            '</tr>';
                    });
                    tbody.html(html);
                },
                error: function() {
                    $('#admit-card-tbody').html('<tr><td colspan="10" class="text-center fze text-danger py-4"><i class="bi bi-exclamation-triangle me-2"></i>Failed to load data.</td></tr>');
                }
            });
        }

        // Filter change handlers
        $(document).on('change', '#admit-card-institute-filter', function() {
            loadAdmitCards();
        });

        // Load admit cards when section first opens - wait for filter selection
        $(document).on('click', '.nav-admin-institute-admit-card', function() {
            $('#admit-card-tbody').html('<tr><td colspan="10" class="text-center fze text-muted py-4"><i class="bi bi-info-circle me-2"></i>Select department and filters to load admit cards.</td></tr>');
        });

        let admitCardSearchTimer;
        $(document).on('keyup', '#admit-card-search-input', function() {
            clearTimeout(admitCardSearchTimer);
            admitCardSearchTimer = setTimeout(loadAdmitCards, 500);
        });

        // Approve All
        $(document).on('click', '#admit-card-approve-all-btn', function() {
            const session = $('#admit-card-session-filter').val();
            const batch = $('#admit-card-batch-filter').val();
            const department = $('#admit-card-dept-filter').val();
            const course = $('#admit-card-course-filter').val();
            const year = $('#admit-card-year-filter').find(':selected').data('year') || '';
            const semester = $('#admit-card-year-filter').find(':selected').data('semester') || '';
            if (!session) {
                alert('Please select a session first.');
                return;
            }
            if (!year && !semester) {
                alert('Please select a year/semester first.');
                return;
            }
            if (!confirm('Approve all pending admit cards for this criteria?')) return;
            const btn = $(this);
            btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>Approving...');
            $.ajax({
                url: '{{ route("admin-admit-cards-approve-all") }}',
                type: 'POST',
                data: { _token: '{{ csrf_token() }}', session, batch, department, course, year, semester },
                success: function(res) {
                    alert(res.message || 'All pending admit cards approved successfully.');
                    loadAdmitCards();
                },
                error: function(xhr) {
                    const msg = (xhr.responseJSON && xhr.responseJSON.message) || 'Failed to approve admit cards.';
                    alert(msg);
                },
                complete: function() {
                    btn.prop('disabled', false).html('<i class="bi bi-check-all me-1"></i>Approve All');
                }
            });
        });

        // Toggle Hold
        $(document).on('click', '.admit-card-hold-btn', function() {
            const id = $(this).data('id');
            if (!confirm('Place this admit card on hold?')) return;
            const btn = $(this);
            btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span>');
            $.ajax({
                url: '{{ url("admin/admit-cards/toggle-hold") }}/' + id,
                type: 'POST',
                data: { _token: '{{ csrf_token() }}' },
                success: function() { loadAdmitCards(); },
                error: function() { alert('Failed to toggle hold.'); btn.prop('disabled', false).html('<i class="bi bi-lock me-1"></i>Hold'); }
            });
        });

        $(document).on('click', '.admit-card-unhold-btn', function() {
            const id = $(this).data('id');
            if (!confirm('Remove hold from this admit card?')) return;
            const btn = $(this);
            btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span>');
            $.ajax({
                url: '{{ url("admin/admit-cards/toggle-hold") }}/' + id,
                type: 'POST',
                data: { _token: '{{ csrf_token() }}' },
                success: function() { loadAdmitCards(); },
                error: function() { alert('Failed to remove hold.'); btn.prop('disabled', false).html('<i class="bi bi-unlock me-1"></i>Unhold'); }
            });
        });

        // View Admit Card (with loading state)
        $(document).on('click', '.admit-card-view-btn', function() {
            const studentId = $(this).data('student');
            const cardId = $(this).data('card');
            const btn = $(this);
            const originalHtml = btn.html();
            btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>Generating...');
            $('#admit-card-loading-overlay').fadeIn(200);

            const win = window.open('{{ url("admin/admit-card/pdf") }}/' + studentId + '?card_id=' + encodeURIComponent(cardId), '_blank');

            let attempts = 0;
            const checkInterval = setInterval(function() {
                attempts++;
                try {
                    if (win && win.document && win.document.readyState === 'complete') {
                        clearInterval(checkInterval);
                        finishLoading(btn, originalHtml);
                        return;
                    }
                } catch(e) {}
                if (attempts > 30) {
                    clearInterval(checkInterval);
                    finishLoading(btn, originalHtml);
                }
            }, 500);

            setTimeout(function() {
                finishLoading(btn, originalHtml);
                if (!win || win.closed) {
                    alert('Popup blocked! Please allow popups for this site to view admit cards.');
                }
            }, 8000);

            function finishLoading(btn, originalHtml) {
                btn.prop('disabled', false).html(originalHtml);
                $('#admit-card-loading-overlay').fadeOut(200);
            }
        });        $('#landing-content-view-data-form').on('submit', function(e) {
            e.preventDefault();
            let formData = new FormData(this);
            const Headline = $(this).find('#website-headline').val();
            const VideoTagline = $(this).find('#website-video-tagline').val();
            const Video = $(this).find('#website-video')[0].files[0];
            if (Headline == '' || VideoTagline == '' || !Video) {
                $(this).find('.landing-content-view-data-form-result').html(`

                    <div class="alert alert-danger alert-dismissible fade show text-center fze" role="alert">
                        <i class="bi bi-exclamation-triangle me-3"></i><strong>All fields required!</strong>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>

                `);
                return;

            }
            if (Video.size > 41943040) {
                    $(this).find('.landing-content-view-data-form-result').html(`

                            <div class="alert alert-danger alert-dismissible fade show text-center fze" role="alert">
                                <i class="bi bi-dash-circle me-3"></i><strong>Video size should be less than 40 MB!</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>

                        `);
                    return;
                }
            // Show loading state
            const $submitBtn = $(this).find('button[type="submit"]');
            const originalBtnHtml = $submitBtn.html();
            $submitBtn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2" role="status"></span>Uploading...');
            $.ajax({
                url: "{{ route('update-landing-content') }}",
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.status == 'success') {
                        $('#landing-content-view-data-form').find('.landing-content-view-data-form-result').html(`

                            <div class="alert alert-success alert-dismissible fade show text-center fze" role="alert">
                                <strong><i class="bi bi-emoji-smile me-3"></i>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>

                            `);
                        fetchLandingContent();
                        $('#landing-content-view-data-form')[0].reset();
                    }

                },
                error: function(xhr, status, error) {
                    let errorMessages = '';
                    try {
                        const json = xhr.responseJSON;
                        if (json && json.errors) {
                            for (var key in json.errors) {
                                if (json.errors.hasOwnProperty(key)) {
                                    errorMessages += json.errors[key];
                                }
                            }
                        } else if (json && json.message) {
                            errorMessages = json.message;
                        } else {
                            errorMessages = 'Upload failed. Please check that the video is under 40 MB and try again.';
                        }
                    } catch(e) {
                        errorMessages = 'An unexpected error occurred during upload.';
                    }
                    $('#landing-content-view-data-form').find('.landing-content-view-data-form-result').html(`

                        <div class="alert alert-info alert-dismissible fade show text-center fze" role="alert">
                            <strong><i class="bi bi-emoji-frown me-3"></i>${errorMessages}</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>

                        `);
                },
                complete: function() {
                    $submitBtn.prop('disabled', false).html(originalBtnHtml);
                }
            });
        });

        $('#campus-images-content-view-data-form').on('submit', function(e) {
            e.preventDefault();
            let formData = new FormData(this);
            const campusimgTagline = $(this).find('#website-campus-images-tagline').val();
            const campusImg = $(this).find('#website-campus-images')[0].files[0];
            if (campusimgTagline == '' || !campusImg) {
                $(this).find('.campus-images-content-view-data-form-result').html(`

                    <div class="alert alert-danger alert-dismissible fade show text-center fze" role="alert">
                        <i class="bi bi-exclamation-triangle me-3"></i><strong>All fields required!</strong>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>

                `);
                return;

            }
            if (campusImg.size > 307200) {
                $(this).find('.campus-images-content-view-data-form-result').html(`

                        <div class="alert alert-danger alert-dismissible fade show text-center fze" role="alert">
                            <i class="bi bi-dash-circle me-3"></i><strong>Campus image size should be less than 300KB!</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>

                    `);
                return;
            }
            $.post({
                url: "{{ route('create-campus-content') }}",
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.status == 'success') {
                        $('#campus-images-content-view-data-form').find('.campus-images-content-view-data-form-result').html(`

                            <div class="alert alert-success alert-dismissible fade show text-center fze" role="alert">
                                <strong><i class="bi bi-emoji-smile me-3"></i>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>

                            `);
                        fetchCampusContent();
                        $('#campus-images-content-view-data-form')[0].reset();
                    }

                },
                error: function(xhr, status, error) {
                    let errors = xhr.responseJSON.errors;
                    let errorMessages = '';
                    for (var key in errors) {
                        if (errors.hasOwnProperty(key)) {
                            errorMessages += errors[key];
                        }
                    }
                    $('#campus-images-content-view-data-form').find('.campus-images-content-view-data-form-result').html(`

                        <div class="alert alert-info alert-dismissible fade show text-center fze" role="alert">
                            <strong><i class="bi bi-emoji-frown me-3"></i>${errorMessages}</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>

                        `);
                }
            });
        });

        $('#notices-content-view-data-form').on('submit', function(e) {
            e.preventDefault();
            let formData = new FormData(this);
            const Noticecontent = $(this).find('#website-notices-content').val();
            const Noticefile = $(this).find('#website-notices-file')[0].files[0];
            const NewUntilRaw = $(this).find('#website-notices-new-until').val().trim();
            const ddmmyyyy = /^(\d{2})\/(\d{2})\/(\d{4})$/;
            const isodd = ddmmyyyy.test(NewUntilRaw);
            const iso = /^(\d{4})-(\d{2})-(\d{2})$/;
            const isiso = iso.test(NewUntilRaw);
            if (Noticecontent == '' || !Noticefile || (!isodd && !isiso)) {
                $(this).find('.notices-content-view-data-form-result').html(`

                    <div class="alert alert-danger alert-dismissible fade show text-center fze" role="alert">
                        <i class="bi bi-exclamation-triangle me-3"></i><strong>${(!isodd && !isiso && Noticecontent && Noticefile) ? 'Date must be in dd/mm/yyyy or YYYY-MM-DD format!' : 'All fields required!'}</strong>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>

                `);
                return;

            }
            if (isiso) {
                formData.set('website-notices-new-until', NewUntilRaw);
            } else {
                const match = NewUntilRaw.match(ddmmyyyy);
                formData.set('website-notices-new-until', match[3] + '-' + match[2] + '-' + match[1]);
            }
            $.post({
                url: "{{ route('create-notice-content') }}",
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.status == 'success') {
                        $('#notices-content-view-data-form').find('.notices-content-view-data-form-result').html(`

                            <div class="alert alert-success alert-dismissible fade show text-center fze" role="alert">
                                <strong><i class="bi bi-emoji-smile me-3"></i>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>

                            `);
                        fetchNoticesContent();
                        $('#notices-content-view-data-form')[0].reset();
                    }

                },
                error: function(xhr, status, error) {
                    let errors = xhr.responseJSON.errors;
                    let errorMessages = '';
                    for (var key in errors) {
                        if (errors.hasOwnProperty(key)) {
                            errorMessages += errors[key];
                        }
                    }
                    $('#notices-content-view-data-form').find('.notices-content-view-data-form-result').html(`

                        <div class="alert alert-info alert-dismissible fade show text-center fze" role="alert">
                            <strong><i class="bi bi-emoji-frown me-3"></i>${errorMessages}</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>

                        `);
                }
            });
        });

        $('#courses-content-view-data-form').on('submit', function(e) {
            e.preventDefault();
            $('#website-course-description').val(createCourseQuill.root.innerHTML);
            let formData = new FormData(this);
            const Coursecontent = $(this).find('#website-course-about').val();
            const CourseImgTags = $(this).find('#website-course-image-tags').val();
            const CourseImg = $(this).find('#website-course-image')[0].files[0];
            if (Coursecontent == '' || CourseImgTags == '' || !CourseImg) {
                $(this).find('.courses-content-view-data-form-result').html(`

                    <div class="alert alert-danger alert-dismissible fade show text-center fze" role="alert">
                        <i class="bi bi-exclamation-triangle me-3"></i><strong>All fields required!</strong>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>

                `);
                return;

            }
            if (CourseImg.size > 2097152) {
                $(this).find('.courses-content-view-data-form-result').html(`

                        <div class="alert alert-danger alert-dismissible fade show text-center fze" role="alert">
                            <i class="bi bi-dash-circle me-3"></i><strong>Course image must be less than 2 MB!</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>

                    `);
                return;
            }
            const allowedTypes = ['image/jpeg', 'image/png', 'image/jpg'];
            if (!allowedTypes.includes(CourseImg.type)) {
                $(this).find('.courses-content-view-data-form-result').html(`
                        <div class="alert alert-danger alert-dismissible fade show text-center fze" role="alert">
                            <i class="bi bi-dash-circle me-3"></i><strong>Only PNG, JPG, and JPEG files are allowed!</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    `);
                return;
            }
            const img = new Image();
            const $form = $(this);
            img.onload = function() {
                if (this.width < 800 || this.height < 400) {
                    $form.find('.courses-content-view-data-form-result').html(`
                        <div class="alert alert-danger alert-dismissible fade show text-center fze" role="alert">
                            <i class="bi bi-dash-circle me-3"></i><strong>Image must be at least 800x400 pixels!</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    `);
                    return;
                }
                submitCreateCourseForm(formData);
            };
            img.onerror = function() {
                $form.find('.courses-content-view-data-form-result').html(`
                    <div class="alert alert-danger alert-dismissible fade show text-center fze" role="alert">
                        <i class="bi bi-dash-circle me-3"></i><strong>Invalid image file!</strong>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                `);
            };
            img.src = URL.createObjectURL(CourseImg);
        });

        function submitCreateCourseForm(formData) {
            $.post({
                url: "{{ route('create-course-content') }}",
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.status == 'success') {
                        $('#courses-content-view-data-form').find('.courses-content-view-data-form-result').html(`

                            <div class="alert alert-success alert-dismissible fade show text-center fze" role="alert">
                                <strong><i class="bi bi-emoji-smile me-3"></i>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>

                            `);
                        fetchCoursesContent();
                        $('#courses-content-view-data-form')[0].reset();
                    }

                },
                error: function(xhr) {
                    let errorMessages = '';
                    const json = xhr.responseJSON;
                    if (json && json.errors) {
                        for (var key in json.errors) {
                            if (json.errors.hasOwnProperty(key)) errorMessages += json.errors[key] + ' ';
                        }
                    } else if (json && json.message) {
                        errorMessages = json.message;
                    } else {
                        errorMessages = 'An unexpected error occurred.';
                    }
                    $('#courses-content-view-data-form').find('.courses-content-view-data-form-result').html(`
                        <div class="alert alert-danger alert-dismissible fade show text-center fze" role="alert">
                            <strong><i class="bi bi-emoji-frown me-3"></i>${errorMessages.trim()}</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        `);
                }
            });
        }

        $('#youtube-videos-content-view-data-form').on('submit', function(e) {
            e.preventDefault();
            let formData = new FormData(this);
            const Videostags = $(this).find('#website-youtube-videos-images-tags').val();
            const VideosUrl = $(this).find('#website-youtube-videos-url').val();
            const Videosimg = $(this).find('#website-video-image')[0].files[0];
            if (Videostags == '' || VideosUrl == '' || !Videosimg) {
                $(this).find('.youtube-videos-content-view-data-form-result').html(`

                    <div class="alert alert-danger alert-dismissible fade show text-center fze" role="alert">
                        <i class="bi bi-exclamation-triangle me-3"></i><strong>All fields required!</strong>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>

                `);
                return;

            }
            if (Videosimg.size > 512000) {
                $(this).find('.youtube-videos-content-view-data-form-result').html(`

                        <div class="alert alert-danger alert-dismissible fade show text-center fze" role="alert">
                            <i class="bi bi-dash-circle me-3"></i><strong>Video image file size should be less than 500KB!</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>

                    `);
                return;
            }
            $.post({
                url: "{{ route('create-video-content') }}",
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.status == 'success') {
                        $('#youtube-videos-content-view-data-form').find('.youtube-videos-content-view-data-form-result').html(`

                            <div class="alert alert-success alert-dismissible fade show text-center fze" role="alert">
                                <strong><i class="bi bi-emoji-smile me-3"></i>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>

                            `);
                        fetchVideoContent();
                        $('#youtube-videos-content-view-data-form')[0].reset();
                    }

                },
                error: function(xhr, status, error) {
                    let errors = xhr.responseJSON.errors;
                    let errorMessages = '';
                    for (var key in errors) {
                        if (errors.hasOwnProperty(key)) {
                            errorMessages += errors[key];
                        }
                    }
                    $('#youtube-videos-content-view-data-form').find('.youtube-videos-content-view-data-form-result').html(`

                        <div class="alert alert-info alert-dismissible fade show text-center fze" role="alert">
                            <strong><i class="bi bi-emoji-frown me-3"></i>${errorMessages}</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>

                        `);
                }
            });
        });

        $('#placement-partners-content-view-data-form').on('submit', function(e) {
            e.preventDefault();
            let formData = new FormData(this);
            const Partnername = $(this).find('#website-partner-name').val();
            const Partnerimg = $(this).find('#website-partner-image')[0].files[0];
            if (Partnername == '' || !Partnerimg) {
                $(this).find('.placement-partners-content-view-data-form-result').html(`

                    <div class="alert alert-danger alert-dismissible fade show text-center fze" role="alert">
                        <i class="bi bi-exclamation-triangle me-3"></i><strong>All fields required!</strong>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>

                `);
                return;

            }
            if (Partnerimg.size > 256000) {
                $(this).find('.placement-partners-content-view-data-form-result').html(`

                        <div class="alert alert-danger alert-dismissible fade show text-center fze" role="alert">
                            <i class="bi bi-dash-circle me-3"></i><strong>Partner image file size should be less than 250KB!</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>

                    `);
                return;
            }
            $.post({
                url: "{{ route('create-partner-content') }}",
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.status == 'success') {
                        $('#placement-partners-content-view-data-form').find('.placement-partners-content-view-data-form-result').html(`

                            <div class="alert alert-success alert-dismissible fade show text-center fze" role="alert">
                                <strong><i class="bi bi-emoji-smile me-3"></i>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>

                            `);
                        fetchPlacementPartnerContent();
                        $('#placement-partners-content-view-data-form')[0].reset();
                    }

                },
                error: function(xhr, status, error) {
                    let errors = xhr.responseJSON.errors;
                    let errorMessages = '';
                    for (var key in errors) {
                        if (errors.hasOwnProperty(key)) {
                            errorMessages += errors[key];
                        }
                    }
                    $('#placement-partners-content-view-data-form').find('.placement-partners-content-view-data-form-result').html(`

                        <div class="alert alert-info alert-dismissible fade show text-center fze" role="alert">
                            <strong><i class="bi bi-emoji-frown me-3"></i>${errorMessages}</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>

                        `);
                }
            });
        });

        $('#membership-images-content-view-data-form').on('submit', function(e) {
            e.preventDefault();
            let formData = new FormData(this);
            const Membername = $(this).find('#website-member-name').val();
            const Memberimg = $(this).find('#website-member-image')[0].files[0];
            if (Membername == '' || !Memberimg) {
                $(this).find('.membership-images-content-view-data-form-result').html(`

                    <div class="alert alert-danger alert-dismissible fade show text-center fze" role="alert">
                        <i class="bi bi-exclamation-triangle me-3"></i><strong>All fields required!</strong>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>

                `);
                return;

            }
            if (Memberimg.size > 256000) {
                $(this).find('.membership-images-content-view-data-form-result').html(`

                        <div class="alert alert-danger alert-dismissible fade show text-center fze" role="alert">
                            <i class="bi bi-dash-circle me-3"></i><strong>Member image file size should be less than 250KB!</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>

                    `);
                return;
            }
            $.post({
                url: "{{ route('create-member-content') }}",
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.status == 'success') {
                        $('#membership-images-content-view-data-form').find('.membership-images-content-view-data-form-result').html(`

                            <div class="alert alert-success alert-dismissible fade show text-center fze" role="alert">
                                <strong><i class="bi bi-emoji-smile me-3"></i>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>

                            `);
                        fetchMemberContent();
                        $('#membership-images-content-view-data-form')[0].reset();
                    }

                },
                error: function(xhr, status, error) {
                    let errors = xhr.responseJSON.errors;
                    let errorMessages = '';
                    for (var key in errors) {
                        if (errors.hasOwnProperty(key)) {
                            errorMessages += errors[key];
                        }
                    }
                    $('#membership-images-content-view-data-form').find('.membership-images-content-view-data-form-result').html(`

                        <div class="alert alert-info alert-dismissible fade show text-center fze" role="alert">
                            <strong><i class="bi bi-emoji-frown me-3"></i>${errorMessages}</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>

                        `);
                }
            });
        });

        $('#testimonials-content-view-data-form').on('submit', function(e) {
            e.preventDefault();
            let formData = new FormData(this);
            const name = $(this).find('#testimonial-name').val();
            const designation = $(this).find('#testimonial-designation').val();
            const review = $(this).find('#testimonial-review').val();
            if (!name || !designation || !review) {
                $(this).find('.testimonials-content-view-data-form-result').html(`
                    <div class="alert alert-danger alert-dismissible fade show text-center fze" role="alert">
                        <i class="bi bi-exclamation-triangle me-2"></i><strong>Name, designation and review are required!</strong>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>`);
                return;
            }
            $.post({
                url: '{{ route("create-testimonial-content") }}',
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.status === 'success') {
                        $('#testimonials-content-view-data-form').find('.testimonials-content-view-data-form-result').html(`
                            <div class="alert alert-success alert-dismissible fade show text-center fze" role="alert">
                                <strong><i class="bi bi-emoji-smile me-2"></i>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>`);
                        fetchTestimonialsContent();
                        $('#testimonials-content-view-data-form')[0].reset();
                    }
                },
                error: function(xhr) {
                    let errorMessages = '';
                    const json = xhr.responseJSON;
                    if (json && json.errors) {
                        for (var key in json.errors) {
                            if (json.errors.hasOwnProperty(key)) errorMessages += json.errors[key] + ' ';
                        }
                    } else if (json && json.message) {
                        errorMessages = json.message;
                    } else {
                        errorMessages = 'An unexpected error occurred.';
                    }
                    $('#testimonials-content-view-data-form').find('.testimonials-content-view-data-form-result').html(`
                        <div class="alert alert-danger alert-dismissible fade show text-center fze" role="alert">
                            <strong><i class="bi bi-emoji-frown me-2"></i>${errorMessages.trim()}</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>`);
                }
            });
        });

        $('#blogs-content-view-data-form').on('submit', function(e) {
            e.preventDefault();
            $('#website-blog-content').val(blogContentQuill.root.innerHTML);
            let formData = new FormData(this);
            const Blogtitle = $(this).find('#website-blog-title').val();
            const Blogcontent = $(this).find('#website-blog-content').val();
            const Blogimg = $(this).find('#website-blog-image')[0].files[0];
            if (Blogtitle == '' || Blogcontent == '' || !Blogimg) {
                $(this).find('.blogs-content-view-data-form-result').html(`

                    <div class="alert alert-danger alert-dismissible fade show text-center fze" role="alert">
                        <i class="bi bi-exclamation-triangle me-3"></i><strong>All fields required!</strong>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>

                `);
                return;

            }
            if (Blogimg.size > 512000) {
                $(this).find('.blogs-content-view-data-form-result').html(`

                        <div class="alert alert-danger alert-dismissible fade show text-center fze" role="alert">
                            <i class="bi bi-dash-circle me-3"></i><strong>Blog image file size should be less than 500KB!</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>

                    `);
                return;
            }
            $.post({
                url: "{{ route('create-blog-content') }}",
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.status == 'success') {
                        $('#blogs-content-view-data-form').find('.blogs-content-view-data-form-result').html(`

                            <div class="alert alert-success alert-dismissible fade show text-center fze" role="alert">
                                <strong><i class="bi bi-emoji-smile me-3"></i>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>                     `);                     fetchBlogsContent();
                          $('#blogs-content-view-data-form')[0].reset();
                          blogContentQuill.root.innerHTML = '';
                      }
  
                  },
                  error: function(xhr, status, error) {
                      let errors = xhr.responseJSON.errors;
                    let errorMessages = '';
                    for (var key in errors) {
                        if (errors.hasOwnProperty(key)) {
                            errorMessages += errors[key];
                        }
                    }
                    $('#blogs-content-view-data-form').find('.blogs-content-view-data-form-result').html(`

                        <div class="alert alert-info alert-dismissible fade show text-center fze" role="alert">
                            <strong><i class="bi bi-emoji-frown me-3"></i>${errorMessages}</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>

                        `);
                }
            });
        });

        function fetchLandingContent() {
            $.get('{{ route("fetch-landing-content") }}', function(response) {
                if (response.length && response[0]) {
                    const item = response[0];
                    const videoUrl = '{{ asset("storage") }}/' + item.landing_videofile;
                    $('#landing-content-preview-body').html(`
                        <div class="row g-4 align-items-start">
                            <div class="col-md-5">
                                <div class="mb-3">
                                    <p class="fze main-font fw-bold mb-1 text-capitalize" style="color:#7a0202"><i class="bi bi-type me-2"></i>Headline</p>
                                    <p class="fze main-font border rounded-2 p-2 bg-light mb-0">${item.landing_headline ?? '—'}</p>
                                </div>
                                <div>
                                    <p class="fze main-font fw-bold mb-1 text-capitalize" style="color:#7a0202"><i class="bi bi-chat-text me-2"></i>Video Tagline</p>
                                    <p class="fze main-font border rounded-2 p-2 bg-light mb-0">${item.landing_videotagline ?? '—'}</p>
                                </div>
                            </div>
                            <div class="col-md-7">
                                <p class="fze main-font fw-bold mb-1 text-capitalize" style="color:#7a0202"><i class="bi bi-camera-video me-2"></i>Banner Video</p>
                                <video controls class="w-100 rounded-2 shadow-sm" style="max-height:32vh; object-fit:cover; background:#000;">
                                    <source src="${videoUrl}" type="video/mp4">
                                    Your browser does not support the video tag.
                                </video>
                            </div>
                        </div>
                    `);
                } else {
                    $('#landing-content-preview-body').html('<p class="text-muted fze text-center mb-0"><i class="bi bi-inbox me-2"></i>No landing content saved yet. Use the form above to add it.</p>');
                }
            }).fail(function() {
                $('#landing-content-preview-body').html('<p class="text-danger fze text-center mb-0"><i class="bi bi-exclamation-triangle me-2"></i>Failed to load landing content.</p>');
            });
        }

        function fetchTestimonialsContent() {
            $.get('{{ route("fetch-testimonial-content") }}', (response) => {
                const content = response.length ?
                    response.map((item, index) => {
                        const photoUrl = item.testimonial_image
                            ? '{{ asset("storage") }}/' + item.testimonial_image
                            : '{{ asset("assets/images/placeholder.jpg") }}';
                        const stars = Array.from({length: 5}, (_, i) =>
                            `<i class="fa-${i < item.testimonial_rating ? 'solid' : 'regular'} fa-star" style="color:#fbd13a;"></i>`
                        ).join('');
                        const deleteUrl = '{{ route("delete-testimonial-content", ":id") }}'.replace(':id', item.id);
                        return `
                            <tr>
                                <th class="fze text-center" style="color:#7a0202;">${index + 1}</th>
                                <td class="fze" style="color:#7a0202;">${item.testimonial_name}</td>
                                <td class="fze" style="color:#7a0202;">${item.testimonial_designation}</td>
                                <td class="fze" style="color:#7a0202; max-width:200px;" class="text-truncate">${item.testimonial_review}</td>
                                <td class="fze text-center" style="color:#7a0202;">${stars}</td>
                                <td class="text-center" style="color:#7a0202;">
                                    <img src="${photoUrl}" alt="${item.testimonial_name}" style="height:5vh;width:5vh;object-fit:cover;border-radius:50%;" onerror="this.style.display='none'">
                                </td>
                                <td class="text-center" style="color:#7a0202;">
                                    <div class="d-flex justify-content-center align-items-center gap-1">
                                        <button class="btn web-btn-2 fze update-testimonial-tr" data-id="${item.id}" data-name="${item.testimonial_name}" data-designation="${item.testimonial_designation}" data-review="${item.testimonial_review}" data-rating="${item.testimonial_rating}" type="button" data-bs-toggle="modal" data-bs-target="#update-testimonial-modal"><i class="bi bi-pencil-square"></i></button>
                                        <form action="${deleteUrl}" method="POST" class="testimonial-delete mb-0">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn web-btn-3 fze" type="submit"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        `;
                    }).join('') :
                    '<tr><td colspan="7" class="text-center text-muted fze py-3">No testimonials added yet.</td></tr>';

                $('#testimonials-content-view-data-table tbody').html(content);
            }).fail(() => {
                $('#testimonials-content-view-data-table tbody').html('<tr><td colspan="7" class="text-center text-danger fze py-3">Failed to load testimonials.</td></tr>');
            });
        }

        function fetchCampusContent() {
            $.get('{{ route("fetch-campus-content") }}', (response) => {
                const content = response.length ?
                    response.map((item, index) => {
                        const campusImgUrl = '{{ asset("storage") }}/' + item.campus_img;
                        const deleteUrl = '{{ route("delete-campus-content", ":id") }}'.replace(':id', item.id);
                        return `
                                <tr>
                                    <th scope="row" class="text-capitalize fze col-md-2 text-center" style="color: #7a0202 !important;">${index + 1}</th>
                                    <td class="text-capitalize fze col-md-5 text-truncate" style="color: #7a0202 !important; max-width: 100px;">${item.img_tag}</td>
                                    <td class="text-capitalize fze col-md-3" style="color: #7a0202 !important;">
                                        <img src="${campusImgUrl}" alt="${item.img_tag}" class="img-fluid" style="height: 15vh; width: 100%; object-fit: contain;">
                                    </td>
                                    <td class="text-capitalize fze col-md-2" style="color: #7a0202 !important;">
                                    <div class="d-flex justify-content-center align-items-center">
                                        <button class="btn web-btn-2 fze me-2 update-campus-tr" data-id="${item.id}" type="button" data-bs-toggle="modal" data-bs-target="#update-campus-modal"><i class="bi bi-pencil-square"></i></button>
                                        <form action="${deleteUrl}" method="POST" class="campus-img-delete me-2">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn web-btn-3 fze" type="submit"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </div>
                                    </td>
                                </tr>
                            `;
                    }).join('') :
                    '<p>No content found.</p>';

                $('#campus-images-content-view-data-table tbody').html(content);
            }).fail(() => alert('An error occurred while fetching data.'));
        }

        function fetchNoticesContent() {
            // cache: false appends a timestamp, so the browser never serves a stale
            // cached response after an update — the table always shows fresh data.
            $.ajax({
                url: '{{ route("fetch-notice-content") }}',
                method: 'GET',
                cache: false,
                success: (response) => {
                const content = response.length ?
                    response.map((item, index) => {
                        const NoticeFileUrl = '{{ asset("storage") }}/' + item.notice_file;
                        const deleteUrl = '{{ route("delete-notice-content", ":id") }}'.replace(':id', item.id);
                        return `
                                <tr>
                                    <th scope="row" class="text-capitalize fze col-md-2 text-center" style="color: #7a0202 !important;">${index + 1}</th>
                                    <td class="text-capitalize fze col-md-3 text-truncate" style="color: #7a0202 !important; max-width: 100px;">${item.notice_content}</td>
                                    <td class="text-capitalize fze col-md-3 text-center" style="color: #7a0202 !important;">
                                         <a href="${NoticeFileUrl}" target="_blank" class="fze main-font"><i class="bi bi-filetype-pdf"></i></a>
                                    </td>
                                    <td class="text-capitalize fze col-md-2 text-center" style="color: #7a0202 !important;">
                                        ${item.new_until ? '<span class="badge bg-success fze">Until ' + item.new_until.split('-').reverse().join('/') + '</span>' : '<span class="text-muted fze">&#8212;</span>'}
                                    </td>
                                    <td class="text-capitalize fze col-md-2" style="color: #7a0202 !important;">
                                    <div class="d-flex justify-content-center align-items-center">
                                        <button class="btn web-btn-2 fze me-2 update-notice-tr" data-id="${item.id}" data-new-until="${item.new_until || ''}" type="button" data-bs-toggle="modal" data-bs-target="#update-notice-modal"><i class="bi bi-pencil-square"></i></button>
                                        <form action="${deleteUrl}" method="POST" class="notice-delete me-2">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn web-btn-3 fze" type="submit"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </div>
                                    </td>
                                </tr>
                            `;
                    }).join('') :
                    '<p>No content found.</p>';

                // Destroy any existing DataTable FIRST. DataTables' destroy() restores
                // the tbody to the rows it cached when initialised, so destroying AFTER
                // inserting the new rows would wipe them — leaving the table stale after
                // an update/add/delete (the reported bug). Order: destroy → insert fresh
                // rows → re-init.
                const $noticesTable = $('#notices-content-view-data-table');
                if ($.fn.DataTable.isDataTable($noticesTable[0])) {
                    $noticesTable.DataTable().destroy();
                }
                $('#notices-content-view-data-table tbody').html(content);
                if (response.length) {
                    $noticesTable.DataTable({ pageLength: 10, ordering: false, lengthChange: false, searching: false });
                }
                },
                error: () => alert('An error occurred while fetching data.')
            });
        }

        function fetchCoursesContent() {
            $.get('{{ route("fetch-course-content") }}', (response) => {
                const content = response.length ?
                    response.map((item, index) => {
                        const CourseImg = '{{ asset("storage") }}/' + item.course_img;
                        const deleteUrl = '{{ route("delete-course-content", ":id") }}'.replace(':id', item.id);
                        return `
                                <tr>
                                    <th scope="row" class="text-capitalize fze col-md-1 text-center" style="color: #7a0202 !important;">${index + 1}</th>
                                    <td class="fze col-md-4" style="color: #7a0202 !important;">${item.about_course}</td>
                                    <td class="fze col-md-3 text-center" style="color: #7a0202 !important;">
                                        <img src="${CourseImg}" alt="${item.course_img_tags}" class="img-fluid rounded-2 shadow-sm" style="height: 8vh; width: 100%; object-fit: cover;" onerror="this.style.display='none'">
                                    </td>
                                    <td class="fze col-md-2 text-truncate" style="color: #7a0202 !important; max-width: 120px;">${item.course_img_tags}</td>
                                    <td class="fze col-md-2" style="color: #7a0202 !important;">
                                        <div class="d-flex justify-content-center align-items-center gap-1">
                                            <button class="btn web-btn-2 fze update-course-tr" data-id="${item.id}" type="button" data-bs-toggle="modal" data-bs-target="#update-course-modal"><i class="bi bi-pencil-square"></i></button>
                                            <form action="${deleteUrl}" method="POST" class="course-delete mb-0">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn web-btn-3 fze" type="submit"><i class="bi bi-trash"></i></button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            `;
                    }).join('') :
                    '<tr><td colspan="5" class="text-center text-muted fze py-3">No courses added yet.</td></tr>';

                $('#courses-content-view-data-table tbody').html(content);
            }).fail(() => {
                $('#courses-content-view-data-table tbody').html('<tr><td colspan="5" class="text-center text-danger fze py-3">Failed to load courses.</td></tr>');
            });
        }

        function fetchVideoContent() {
            $.get('{{ route("fetch-video-content") }}', (response) => {
                const content = response.length ?
                    response.map((item, index) => {
                        const VideoImg = '{{ asset("storage") }}/' + item.video_img;
                        const deleteUrl = '{{ route("delete-video-content", ":id") }}'.replace(':id', item.id);
                        return `
                                <tr>
                                    <th scope="row" class="text-capitalize fze col-md-2 text-center" style="color: #7a0202 !important;">${index + 1}</th>
                                    <td class="text-capitalize fze col-md-2 text-truncate" style="color: #7a0202 !important; max-width: 100px;">${item.video_img_tag}</td>
                                    <td class="fze col-md-3 text-truncate" style="color: #7a0202 !important; max-width: 100px;">${item.video_url}</td>
                                    <td class="text-capitalize fze col-md-3" style="color: #7a0202 !important;">
                                        <img src="${VideoImg}" alt="${item.video_img_tag}" class="img-fluid" style="height: 15vh; width: 100%; object-fit: contain;">
                                    </td>
                                    <td class="text-capitalize fze col-md-2" style="color: #7a0202 !important;">
                                    <div class="d-flex justify-content-center align-items-center">
                                        <button class="btn web-btn-2 fze me-2 update-youtube-tr" data-id="${item.id}" type="button" data-bs-toggle="modal" data-bs-target="#update-youtube-modal"><i class="bi bi-pencil-square"></i></button>
                                        <form action="${deleteUrl}" method="POST" class="youtube-video-delete me-2">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn web-btn-3 fze" type="submit"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </div>
                                    </td>
                                </tr>
                            `;
                    }).join('') :
                    '<p>No content found.</p>';

                $('#youtube-videos-content-view-data-table tbody').html(content);
            }).fail(() => alert('An error occurred while fetching data.'));
        }

        function fetchPlacementPartnerContent() {
            $.get('{{ route("fetch-partner-content") }}', (response) => {
                const content = response.length ?
                    response.map((item, index) => {
                        const PartnerImg = '{{ asset("storage") }}/' + item.partner_img;
                        const deleteUrl = '{{ route("delete-placement-content", ":id") }}'.replace(':id', item.id);
                        return `
                                <tr>
                                    <th scope="row" class="text-capitalize fze col-md-2 text-center" style="color: #7a0202 !important;">${index + 1}</th>
                                    <td class="text-capitalize fze col-md-5 text-truncate" style="color: #7a0202 !important; max-width: 100px;">${item.partner_name}</td>
                                    <td class="text-capitalize fze col-md-3" style="color: #7a0202 !important;">
                                        <img src="${PartnerImg}" alt="${item.partner_name}" class="img-fluid" style="height: 15vh; width: 100%; object-fit: contain;">
                                    </td>
                                    <td class="text-capitalize fze col-md-2" style="color: #7a0202 !important;">
                                    <div class="d-flex justify-content-center align-items-center">
                                        <button class="btn web-btn-2 fze me-2 update-placement-tr" data-id="${item.id}" type="button" data-bs-toggle="modal" data-bs-target="#update-placement-modal"><i class="bi bi-pencil-square"></i></button>
                                        <form action="${deleteUrl}" method="POST" class="placement-delete me-2">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn web-btn-3 fze" type="submit"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </div>
                                    </td>
                                </tr>
                            `;
                    }).join('') :
                    '<p>No content found.</p>';

                $('#placement-partners-content-view-data-table tbody').html(content);
            }).fail(() => alert('An error occurred while fetching data.'));
        }

        function fetchMemberContent() {
            $.get('{{ route("fetch-member-content") }}', (response) => {
                const content = response.length ?
                    response.map((item, index) => {
                        const MemberImg = '{{ asset("storage") }}/' + item.member_img;
                        const deleteUrl = '{{ route("delete-member-content", ":id") }}'.replace(':id', item.id);
                        return `
                                <tr>
                                    <th scope="row" class="text-capitalize fze col-md-2 text-center" style="color: #7a0202 !important;">${index + 1}</th>
                                    <td class="text-capitalize fze col-md-5 text-truncate" style="color: #7a0202 !important; max-width: 100px;">${item.member_name}</td>
                                    <td class="text-capitalize fze col-md-3" style="color: #7a0202 !important;">
                                        <img src="${MemberImg}" alt="${item.member_name}" class="img-fluid" style="height: 15vh; width: 100%; object-fit: contain;">
                                    </td>
                                    <td class="text-capitalize fze col-md-2" style="color: #7a0202 !important;">
                                    <div class="d-flex justify-content-center align-items-center">
                                        <button class="btn web-btn-2 fze me-2 update-member-tr" data-id="${item.id}" type="button" data-bs-toggle="modal" data-bs-target="#update-member-modal"><i class="bi bi-pencil-square"></i></button>
                                        <form action="${deleteUrl}" method="POST" class="member-delete me-2">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn web-btn-3 fze" type="submit"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </div>
                                    </td>
                                </tr>
                            `;
                    }).join('') :
                    '<p>No content found.</p>';

                $('#membership-images-content-view-data-table tbody').html(content);
            }).fail(() => alert('An error occurred while fetching data.'));
        }

        // ── LATEST NEWS CRUD ──
        $('#latest-news-view-data-form').on('submit', function(e) {
            e.preventDefault();
            const $form = $(this);
            const content = $form.find('#news-content').val();
            const newUntilRaw = $form.find('#news-new-until').val().trim();
            if (content == '') {
                $form.find('.latest-news-view-data-form-result').html(`<div class="alert alert-danger alert-dismissible fade show text-center fze" role="alert"><i class="bi bi-exclamation-triangle me-3"></i><strong>Notification content is required!</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>`);
                return;
            }
            // Convert date to ISO format before submitting (like notices does)
            if (newUntilRaw) {
                const ddmmyyyy = /^(\d{2})\/(\d{2})\/(\d{4})$/;
                const iso = /^(\d{4})-(\d{2})-(\d{2})$/;
                const m = newUntilRaw.match(ddmmyyyy);
                const i = newUntilRaw.match(iso);
                if (!m && !i) {
                    $form.find('.latest-news-view-data-form-result').html(`<div class="alert alert-danger alert-dismissible fade show text-center fze" role="alert"><i class="bi bi-exclamation-triangle me-3"></i><strong>Date must be in dd/mm/yyyy or YYYY-MM-DD format!</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>`);
                    return;
                }
                if (m) {
                    // Override the field value with ISO format so the server can validate it as a date
                    $form.find('#news-new-until').val(m[3] + '-' + m[2] + '-' + m[1]);
                }
            }
            $.ajax({
                url: "{{ route('add-latest-news') }}",
                method: 'POST',
                data: $form.serialize(),
                success: function(response) {
                    if (response.status == 200) {
                        $form.find('.latest-news-view-data-form-result').html(`<div class="alert alert-success alert-dismissible fade show text-center fze" role="alert"><strong><i class="bi bi-emoji-smile me-3"></i>${response.message}</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>`);
                        fetchLatestNewsContent();
                        $form[0].reset();
                    }
                },
                error: function(xhr) {
                    let msg = 'An error occurred.';
                    if (xhr.responseJSON && xhr.responseJSON.message) msg = xhr.responseJSON.message;
                    else if (xhr.responseJSON && xhr.responseJSON.errors) msg = Object.values(xhr.responseJSON.errors).flat().join('<br>');
                    $form.find('.latest-news-view-data-form-result').html(`<div class="alert alert-danger alert-dismissible fade show text-center fze" role="alert"><strong>${msg}</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>`);
                }
            });
        });

        function fetchLatestNewsContent() {
            $.get('{{ route("fetch-latest-news") }}', (response) => {
                const content = response.length ?
                    response.map((item, index) => {
                        const today = new Date(); today.setHours(0, 0, 0, 0);
                        const dateStr = item.new_until ? item.new_until.split('T')[0] : null;
                        const newUntil = dateStr ? new Date(dateStr.replace(/-/g, '/')) : null;
                        const showBadge = newUntil && newUntil >= today;
                        const badgeHtml = showBadge ? '<span class="badge bg-danger ms-2" style="font-size:0.6rem;">NEW</span>' : '';
                        const newUntilDisplay = dateStr ? dateStr.split('-').reverse().join('/') : '&mdash;';
                        const statusHtml = item.is_active ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Inactive</span>';
                        const deleteUrl = '{{ route("delete-latest-news", ":id") }}'.replace(':id', item.id);
                        return `<tr>
                            <th scope="row" class="text-center fze">${index + 1}</th>                             <td class="fze">${badgeHtml}${item.news_content}</td>
                            <td class="text-center fze">${newUntilDisplay}</td>
                            <td class="text-center fze">${statusHtml}</td>
                            <td class="text-center fze">                                 <button class="btn btn-info shadow-none border-0 fze me-1 update-latest-news-btn" data-id="${item.id}" data-content="${item.news_content.replace(/"/g, '&quot;')}" data-new-until="${item.new_until ? item.new_until.split('T')[0] : ''}" data-active="${item.is_active}"><i class="fa-solid fa-pen-to-square"></i></button>
                                <form action="${deleteUrl}" method="POST" class="latest-news-delete d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger shadow-none border-0 fze" type="submit"><i class="fa-solid fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>`;
                    }).join('') :
                    '<tr><td colspan="5" class="text-center fze text-muted py-3">No notifications found.</td></tr>';
                $('#latest-news-view-data-table tbody').html(content);
            }).fail(() => alert('An error occurred while fetching data.'));
        }

        // Delete latest news via AJAX
        $(document).on('submit', '.latest-news-delete', function(e) {
            e.preventDefault();
            if (!confirm('Delete this notification?')) return;
            const form = $(this);
            $.ajax({
                url: form.attr('action'),
                method: 'POST',
                data: form.serialize(),
                success: function(response) {
                    if (response.status == 200) {
                        fetchLatestNewsContent();
                    }
                },
                error: function() { alert('Failed to delete notification.'); }
            });
        });

        // Open update modal and populate fields
        $(document).on('click', '.update-latest-news-btn', function() {
            const btn = $(this);
            const id = btn.data('id');
            const content = btn.data('content');
            const newUntil = btn.data('new-until');  // YYYY-MM-DD from server
            const isActive = btn.data('active');

            $('#update-news-id').val(id);
            $('#update-news-content').val(content);
            $('#update-news-is-active').val(isActive ? '1' : '0');

            // Convert YYYY-MM-DD to dd/mm/yyyy for the datepicker
            if (newUntil) {
                const parts = newUntil.split('-');
                $('#update-news-new-until').val(parts[2] + '/' + parts[1] + '/' + parts[0]);
            } else {
                $('#update-news-new-until').val('');
            }

            $('#update-latest-news-modal-form').find('.update-latest-news-modal-result').html('');
            $('#update-latest-news-modal').modal('show');
        });

        // Update latest news submit
        $(document).on('submit', '#update-latest-news-modal-form', function(e) {
            e.preventDefault();
            const $form = $(this);
            const id = $('#update-news-id').val();
            const content = $('#update-news-content').val();
            const dateRaw = $('#update-news-new-until').val().trim();
            const isActive = $('#update-news-is-active').val();

            if (content == '') {
                $form.find('.update-latest-news-modal-result').html('<div class="alert alert-danger alert-dismissible fade show text-center fze" role="alert"><i class="bi bi-exclamation-triangle me-3"></i><strong>Notification content is required!</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                return;
            }

            // Convert dd/mm/yyyy to YYYY-MM-DD for server
            let dateVal = '';
            if (dateRaw) {
                const m = dateRaw.match(/^(\d{2})\/(\d{2})\/(\d{4})$/);
                const i = dateRaw.match(/^(\d{4})-(\d{2})-(\d{2})$/);
                if (m) {
                    dateVal = m[3] + '-' + m[2] + '-' + m[1];
                } else if (i) {
                    dateVal = dateRaw;
                } else {
                    $form.find('.update-latest-news-modal-result').html('<div class="alert alert-danger alert-dismissible fade show text-center fze" role="alert"><i class="bi bi-exclamation-triangle me-3"></i><strong>Date must be in dd/mm/yyyy or YYYY-MM-DD format!</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                    return;
                }
            }

            $.ajax({
                url: '{{ route("update-latest-news", "") }}/' + id,
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    'update-news-content': content,
                    'update-news-new-until': dateVal,
                    'update-news-is-active': isActive
                },
                success: function(response) {
                    if (response.status == 200) {
                        $form.find('.update-latest-news-modal-result').html('<div class="alert alert-success alert-dismissible fade show text-center fze" role="alert"><i class="bi bi-emoji-smile me-3"></i><strong>' + response.message + '</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                        fetchLatestNewsContent();
                        setTimeout(function() {
                            $('#update-latest-news-modal').modal('hide');
                            $form[0].reset();
                        }, 1500);
                    }
                },
                error: function(xhr) {
                    let msg = 'An error occurred.';
                    if (xhr.responseJSON && xhr.responseJSON.message) msg = xhr.responseJSON.message;
                    else if (xhr.responseJSON && xhr.responseJSON.errors) msg = Object.values(xhr.responseJSON.errors).flat().join('<br>');
                    $form.find('.update-latest-news-modal-result').html('<div class="alert alert-danger alert-dismissible fade show text-center fze" role="alert"><strong>' + msg + '</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                }
            });
        });

        function fetchBlogsContent() {
            $.get('{{ route("fetch-blog-content") }}', (response) => {
                const content = response.length ?
                    response.map((item, index) => {
                        const BlogImg = '{{ asset("storage") }}/' + item.blog_image;
                        const deleteUrl = '{{ route("delete-blogs-content", ":id") }}'.replace(':id', item.id);
                        return `
                                <tr>
                                    <th scope="row" class="text-capitalize fze col-md-2 text-center" style="color: #7a0202 !important;">${index + 1}</th>
                                    <td class="text-capitalize fze col-md-3 text-truncate" style="color: #7a0202 !important; max-width: 100px;">${item.blog_title}</td>
                                    <td class="text-capitalize fze col-md-3 text-truncate" style="color: #7a0202 !important; max-width: 100px;">${item.blog_content}</td>
                                    <td class="fze col-md-2 text-center" style="color: #7a0202 !important;">
                                        <img src="${BlogImg}" alt="${item.blog_title}" class="img-fluid rounded-2 shadow-sm" style="height: 8vh; width: 100%; object-fit: cover;" onerror="this.style.display='none'">
                                    </td>
                                    <td class="text-capitalize fze col-md-2" style="color: #7a0202 !important;">
                                    <div class="d-flex justify-content-center align-items-center">
                                        <button class="btn web-btn-2 fze me-2 update-blogs-tr" data-id="${item.id}" type="button" data-bs-toggle="modal" data-bs-target="#update-blog-modal"><i class="bi bi-pencil-square"></i></button>
                                        <form action="${deleteUrl}" method="POST" class="blogs-delete me-2">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn web-btn-3 fze" type="submit"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </div>
                                    </td>
                                </tr>
                            `;
                    }).join('') :
                    '<p>No content found.</p>';

                $('#blogs-content-view-data-table tbody').html(content);
            }).fail(() => alert('An error occurred while fetching data.'));
        }

        function fetchLandingStatistics() {
            $.get('{{ route("fetch-landing-statistics") }}', (response) => {
                const labelMap = {
                    'courses': 'Courses',
                    'students': 'Students',
                    'placements': 'Placements',
                    'members': 'Members',
                    'study_centers': 'Study Centers',
                    'unique_visitors': 'Unique Visitors'
                };
                const iconMap = {
                    'courses': 'bi-book-open-reader',
                    'students': 'bi-person-fill',
                    'placements': 'bi-award',
                    'members': 'bi-people-fill',
                    'study_centers': 'bi-building',
                    'unique_visitors': 'bi-eye-fill'
                };
                const content = response.length ?
                    response.map((item) => {
                        const label = labelMap[item.stat_key] || item.stat_key;
                        const icon = iconMap[item.stat_key] || 'bi-bar-chart';
                        const checked = item.use_dynamic ? 'checked' : '';
                        const displayVal = item.use_dynamic ? item.dynamic_count : item.stat_value;
                        return `
                                <tr>
                                    <td class="text-capitalize fze text-center" style="color: #7a0202 !important;"><i class="bi ${icon} me-1"></i>${label}</td>
                                    <td class="fze text-center" style="color: #7a0202 !important;">
                                        <input type="number" class="form-control form-control-sm shadow-none fze text-center stat-value-input" data-key="${item.stat_key}" value="${item.stat_value}" min="0" style="max-width:100px;margin:0 auto;">
                                    </td>
                                    <td class="fze text-center fw-bold" style="color: #1B6F1B !important;">${item.dynamic_count}</td>
                                    <td class="fze text-center fw-bold" style="color: #7a0202 !important;">${displayVal}</td>
                                    <td class="fze text-center">
                                        <div class="form-check form-switch d-flex justify-content-center">
                                            <input class="form-check-input stat-dynamic-toggle" type="checkbox" data-key="${item.stat_key}" ${checked}>
                                        </div>
                                    </td>
                                    <td class="fze text-center">
                                        <button class="btn web-btn-2 fze save-stat-btn" data-key="${item.stat_key}"><i class="bi bi-check-lg me-1"></i>Save</button>
                                    </td>
                                </tr>
                            `;
                    }).join('') :
                    '<p>No content found.</p>';

                $('#landing-statistics-table tbody').html(content);
            }).fail(() => alert('An error occurred while fetching landing statistics.'));
        }

        setTimeout(() => {
            fetchLandingContent();
            fetchTestimonialsContent();
            fetchCampusContent();
            fetchNoticesContent();
            fetchCoursesContent();
            fetchVideoContent();
            fetchPlacementPartnerContent();
            fetchMemberContent();
            fetchBlogsContent();
            fetchCareerPathsContent();
            fetchAhaEdgeContent();
            fetchLatestNewsContent();
            fetchLandingStatistics();
        }, 1000);

        $(document).on('submit', '.campus-img-delete', function(e) {
            e.preventDefault();
            let form = $(this);
            let url = form.attr('action');

            $.ajax({
                url: url,
                type: "DELETE",
                data: form.serialize(),
                success: function(response) {
                    $('.show-result-images-content-view-data').html(`
                            <div class="alert alert-danger fze text-center alert-dismissible fade show" role="alert">
                                <strong>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        `);
                    fetchCampusContent();
                },
                error: function(response) {
                    $('.show-result-images-content-view-data').html(`
                            <div class="alert alert-danger fze text-center alert-dismissible fade show" role="alert">
                                <strong>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        `);
                }
            });
        });

        $(document).on('click', '.save-stat-btn', function() {
            const key = $(this).data('key');
            const row = $(this).closest('tr');
            const statValue = row.find('.stat-value-input').val();
            const useDynamic = row.find('.stat-dynamic-toggle').is(':checked') ? 1 : 0;

            $.ajax({
                url: '{{ route("update-landing-statistics") }}',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    stat_key: key,
                    stat_value: statValue,
                    use_dynamic: useDynamic
                },
                success: function(response) {
                    $('.landing-statistics-form-result').html(`
                        <div class="alert alert-success fze text-center alert-dismissible fade show" role="alert">
                            <strong>${response.message}</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    `);
                    fetchLandingStatistics();
                },
                error: function(xhr) {
                    const msg = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'An error occurred.';
                    $('.landing-statistics-form-result').html(`
                        <div class="alert alert-danger fze text-center alert-dismissible fade show" role="alert">
                            <strong>${msg}</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    `);
                }
            });
        });

        $(document).on('click', '.update-campus-tr', function() {
            const Imgtagline = $(this).closest('tr').find('td').eq(0).text().trim();
            $('#update-campus-modal-firstinput').val(Imgtagline);
            const campusId = $(this).data('id');
            $('#update-campus-modal').data('id', campusId);
        });

        $('#update-campus-modal-form').on('submit', function(e) {
            e.preventDefault();
            let formData = new FormData(this);
            const campusId = $('#update-campus-modal').data('id');
            const $resultBox = $('#update-campus-modal-form').find('.update-campus-modal-result');
            $.ajax({
                url: "{{ route('update-campus-content', ['id' => '__ID__']) }}".replace('__ID__', campusId),
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.status == 'success') {
                        $resultBox.html(`
                                <div class="alert alert-success alert-dismissible fade show text-center fze" role="alert">
                                    <strong><i class="bi bi-emoji-smile me-3"></i>${response.message}</strong>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            `);
                        fetchCampusContent();
                        $('#update-campus-modal-form')[0].reset();
                        setTimeout(() => { $('#update-campus-modal .btn-close').click(); }, 2000);
                    } else {
                        $resultBox.html(`
                                <div class="alert alert-danger alert-dismissible fade show text-center fze" role="alert">
                                    <strong><i class="bi bi-exclamation-triangle me-3"></i>${response.message || 'Update failed. Please try again.'}</strong>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            `);
                    }
                },
                error: function(xhr) {
                    let errorMessages = '';
                    const json = xhr.responseJSON;
                    if (json && json.errors) {
                        for (var key in json.errors) {
                            if (json.errors.hasOwnProperty(key)) {
                                errorMessages += json.errors[key] + ' ';
                            }
                        }
                    } else if (json && json.message) {
                        errorMessages = json.message;
                    } else {
                        errorMessages = 'An unexpected error occurred.';
                    }
                    $resultBox.html(`
                            <div class="alert alert-danger alert-dismissible fade show text-center fze" role="alert">
                                <strong><i class="bi bi-emoji-frown me-3"></i>${errorMessages.trim()}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        `);
                }
            });
        });

        $(document).on('submit', '.notice-delete', function(e) {
            e.preventDefault();
            let form = $(this);
            let url = form.attr('action');

            $.ajax({
                url: url,
                type: "DELETE",
                data: form.serialize(),
                success: function(response) {
                    $('.show-result-notice-content-view-data').html(`
                            <div class="alert alert-danger fze text-center alert-dismissible fade show" role="alert">
                                <strong>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        `);
                    fetchNoticesContent();
                },
                error: function(response) {
                    $('.show-result-notice-content-view-data').html(`
                            <div class="alert alert-danger fze text-center alert-dismissible fade show" role="alert">
                                <strong>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        `);
                }
            });
        });

        $(document).on('click', '.update-notice-tr', function() {
            const noticeContent = $(this).closest('tr').find('td').eq(0).text().trim();
            $('#update-notice-modal-firstinput').val(noticeContent);
            const noticeId = $(this).data('id');
            $('#update-notice-modal').data('id', noticeId);
            $('#update-notice-modal-thirdinput').val($(this).data('new-until') ? $(this).data('new-until').split('-').reverse().join('/') : '');
        });

        $('#update-notice-modal-form').on('submit', function(e) {
            e.preventDefault();
            let formData = new FormData(this);
            const rawDate = formData.get('update-notice-modal-thirdinput');
            if (rawDate) {
                const m = rawDate.match(/^(\d{2})\/(\d{2})\/(\d{4})$/);
                if (m) {
                    formData.set('update-notice-modal-thirdinput', m[3] + '-' + m[2] + '-' + m[1]);
                }
                // if rawDate is already ISO (YYYY-MM-DD) leave as-is
            }
            const noticeId = $('#update-notice-modal').data('id');
            $.ajax({
                url: "{{ route('update-notice-content', ['id' => '__ID__']) }}".replace('__ID__', noticeId),
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.status == 'success') {
                        $('#update-notice-modal').find('.update-notice-modal-result').html(`
                                <div class="alert alert-success alert-dismissible fade show text-center fze" role="alert">
                                    <strong><i class="bi bi-emoji-smile me-3"></i>${response.message}</strong>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            `);
                        $('#update-notice-modal-form')[0].reset();
                        setTimeout(() => {
                            $('#update-notice-modal .btn-close').click();
                        }, 2000);
                    }
                },
                error: function(xhr, status, error) {
                    let errors = xhr.responseJSON.errors;
                    let errorMessages = '';
                    for (var key in errors) {
                        if (errors.hasOwnProperty(key)) {
                            errorMessages += errors[key];
                        }
                    }
                    $('#update-notice-modal').find('.update-notice-modal-result').html(`
                            <div class="alert alert-info alert-dismissible fade show text-center fze" role="alert">
                                <strong><i class="bi bi-emoji-frown me-3"></i>${errorMessages}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        `);
                    setTimeout(() => {
                        $('#update-notice-modal .btn-close').click();
                    }, 2000);
                }
            });
        });

        // After the update modal finishes closing, refetch the notices API so the
        // table reflects the saved changes (refresh happens on close, not while the
        // modal is still open).
        $('#update-notice-modal').on('hidden.bs.modal', function() {
            fetchNoticesContent();
        });

        $(document).on('submit', '.course-delete', function(e) {
            e.preventDefault();
            let form = $(this);
            let url = form.attr('action');

            $.ajax({
                url: url,
                type: "DELETE",
                data: form.serialize(),
                success: function(response) {
                    $('.show-result-courses-content-view-data').html(`
                            <div class="alert alert-danger fze text-center alert-dismissible fade show" role="alert">
                                <strong>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        `);
                    fetchCoursesContent();
                },
                error: function(response) {
                    $('.show-result-courses-content-view-data').html(`
                            <div class="alert alert-danger fze text-center alert-dismissible fade show" role="alert">
                                <strong>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        `);
                }
            });
        });

        $(document).on('click', '.update-course-tr', function() {
            const courseId = $(this).data('id');
            $('#update-course-modal').data('id', courseId);
            $.get('{{ route("fetch-course-content") }}', function(response) {
                const course = response.find(c => c.id == courseId);
                if (course) {
                    $('#update-course-modal-firstinput').val(course.about_course || '');
                    courseDescriptionQuill.root.innerHTML = course.course_description || '';
                    $('#update-course-modal-thirdinput').val(course.course_img_tags || '');
                }
            });
        });

        $('#update-course-modal-form').on('submit', function(e) {
            e.preventDefault();
            $('#update-course-modal-description').val(courseDescriptionQuill.root.innerHTML);
            let formData = new FormData(this);
            const courseId = $('#update-course-modal').data('id');
            const $resultBox = $('#update-course-modal-form').find('.update-course-modal-result');
            const updateCourseImg = this.querySelector('#update-course-modal-secondinput').files[0];
            if (updateCourseImg) {
                if (updateCourseImg.size > 2097152) {
                    $resultBox.html(`
                        <div class="alert alert-danger alert-dismissible fade show text-center fze" role="alert">
                            <i class="bi bi-dash-circle me-3"></i><strong>Image must be less than 2 MB!</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    `);
                    return;
                }
                const allowedTypes = ['image/jpeg', 'image/png', 'image/jpg'];
                if (!allowedTypes.includes(updateCourseImg.type)) {
                    $resultBox.html(`
                        <div class="alert alert-danger alert-dismissible fade show text-center fze" role="alert">
                            <i class="bi bi-dash-circle me-3"></i><strong>Only PNG, JPG, and JPEG files are allowed!</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    `);
                    return;
                }
                const img = new Image();
                img.onload = function() {
                    if (this.width < 800 || this.height < 400) {
                        $resultBox.html(`
                            <div class="alert alert-danger alert-dismissible fade show text-center fze" role="alert">
                                <i class="bi bi-dash-circle me-3"></i><strong>Image must be at least 800x400 pixels!</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        `);
                        return;
                    }
                    submitUpdateCourseForm(formData, courseId, $resultBox);
                };
                img.onerror = function() {
                    $resultBox.html(`
                        <div class="alert alert-danger alert-dismissible fade show text-center fze" role="alert">
                            <i class="bi bi-dash-circle me-3"></i><strong>Invalid image file!</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    `);
                };
                img.src = URL.createObjectURL(updateCourseImg);
            } else {
                submitUpdateCourseForm(formData, courseId, $resultBox);
            }
        });

        function submitUpdateCourseForm(formData, courseId, $resultBox) {
            $.ajax({
                url: "{{ route('update-course-content', ['id' => '__ID__']) }}".replace('__ID__', courseId),
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.status === 'success') {
                        $resultBox.html(`
                                <div class="alert alert-success alert-dismissible fade show text-center fze" role="alert">
                                    <strong><i class="bi bi-emoji-smile me-3"></i>${response.message}</strong>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            `);
                        fetchCoursesContent();
                        $('#update-course-modal-form')[0].reset();
                        setTimeout(() => { $('#update-course-modal .btn-close').click(); }, 2000);
                    } else {
                        $resultBox.html(`
                                <div class="alert alert-danger alert-dismissible fade show text-center fze" role="alert">
                                    <strong><i class="bi bi-exclamation-triangle me-3"></i>${response.message || 'Update failed. Please try again.'}</strong>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            `);
                    }
                },
                error: function(xhr) {
                    let errorMessages = '';
                    const json = xhr.responseJSON;
                    if (json && json.errors) {
                        for (var key in json.errors) {
                            if (json.errors.hasOwnProperty(key)) errorMessages += json.errors[key] + ' ';
                        }
                    } else if (json && json.message) {
                        errorMessages = json.message;
                    } else {
                        errorMessages = 'An unexpected error occurred.';
                    }
                    $resultBox.html(`
                            <div class="alert alert-danger alert-dismissible fade show text-center fze" role="alert">
                                <strong><i class="bi bi-emoji-frown me-3"></i>${errorMessages.trim()}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        `);
                }
            });
        }

        $(document).on('submit', '.youtube-video-delete', function(e) {
            e.preventDefault();
            let form = $(this);
            let url = form.attr('action');

            $.ajax({
                url: url,
                type: "DELETE",
                data: form.serialize(),
                success: function(response) {
                    $('.show-youtube-content-view-data').html(`
                            <div class="alert alert-danger fze text-center alert-dismissible fade show" role="alert">
                                <strong>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        `);
                    fetchVideoContent();
                },
                error: function(response) {
                    $('.show-youtube-content-view-data').html(`
                            <div class="alert alert-danger fze text-center alert-dismissible fade show" role="alert">
                                <strong>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        `);
                }
            });
        });

        $(document).on('click', '.update-youtube-tr', function() {
            const VideoimgTags = $(this).closest('tr').find('td').eq(0).text().trim();
            $('#update-youtube-modal-firstinput').val(VideoimgTags);
            const VideoUrl = $(this).closest('tr').find('td').eq(1).text().trim();
            $('#update-youtube-modal-thirdinput').val(VideoUrl);
            const videoId = $(this).data('id');
            $('#update-youtube-modal').data('id', videoId);
        });

        $('#update-youtube-modal-form').on('submit', function(e) {
            e.preventDefault();
            let formData = new FormData(this);
            const videoId = $('#update-youtube-modal').data('id');
            $.ajax({
                url: "{{ route('update-youtube-content', ['id' => '__ID__']) }}".replace('__ID__', videoId),
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.status == 'success') {
                        $('#update-youtube-modal').find('.update-youtube-modal-result').html(`
                                <div class="alert alert-success alert-dismissible fade show text-center fze" role="alert">
                                    <strong><i class="bi bi-emoji-smile me-3"></i>${response.message}</strong>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            `);
                        fetchVideoContent();
                        $('#update-youtube-modal-form')[0].reset();
                        setTimeout(() => {
                            $('#update-youtube-modal .btn-close').click();
                        }, 2000);
                    }
                },
                error: function(xhr, status, error) {
                    let errors = xhr.responseJSON.errors;
                    let errorMessages = '';
                    for (var key in errors) {
                        if (errors.hasOwnProperty(key)) {
                            errorMessages += errors[key];
                        }
                    }
                    $('#update-youtube-modal').find('.update-youtube-modal-result').html(`
                            <div class="alert alert-info alert-dismissible fade show text-center fze" role="alert">
                                <strong><i class="bi bi-emoji-frown me-3"></i>${errorMessages}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        `);
                    setTimeout(() => {
                        $('#update-youtube-modal .btn-close').click();
                    }, 2000);
                }
            });
        });

        $(document).on('submit', '.placement-delete', function(e) {
            e.preventDefault();
            let form = $(this);
            let url = form.attr('action');

            $.ajax({
                url: url,
                type: "DELETE",
                data: form.serialize(),
                success: function(response) {
                    $('.show-placement-partners-content-view-data').html(`
                            <div class="alert alert-danger fze text-center alert-dismissible fade show" role="alert">
                                <strong>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        `);
                    fetchPlacementPartnerContent();
                },
                error: function(response) {
                    $('.show-placement-partners-content-view-data').html(`
                            <div class="alert alert-danger fze text-center alert-dismissible fade show" role="alert">
                                <strong>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        `);
                }
            });
        });

        $(document).on('click', '.update-placement-tr', function() {
            const partnerName = $(this).closest('tr').find('td').eq(0).text().trim();
            $('#update-placement-modal-firstinput').val(partnerName);
            const PartnerId = $(this).data('id');
            $('#update-placement-modal').data('id', PartnerId);
        });

        $('#update-placement-modal-form').on('submit', function(e) {
            e.preventDefault();
            let formData = new FormData(this);
            const partnerId = $('#update-placement-modal').data('id');
            $.ajax({
                url: "{{ route('update-partner-content', ['id' => '__ID__']) }}".replace('__ID__', partnerId),
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.status == 'success') {
                        $('#update-placement-modal').find('.update-placement-modal-result').html(`
                                <div class="alert alert-success alert-dismissible fade show text-center fze" role="alert">
                                    <strong><i class="bi bi-emoji-smile me-3"></i>${response.message}</strong>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            `);
                        fetchPlacementPartnerContent();
                        $('#update-placement-modal-form')[0].reset();
                        setTimeout(() => {
                            $('#update-placement-modal .btn-close').click();
                        }, 2000);
                    }
                },
                error: function(xhr, status, error) {
                    let errors = xhr.responseJSON.errors;
                    let errorMessages = '';
                    for (var key in errors) {
                        if (errors.hasOwnProperty(key)) {
                            errorMessages += errors[key];
                        }
                    }
                    $('#update-placement-modal').find('.update-placement-modal-result').html(`
                            <div class="alert alert-info alert-dismissible fade show text-center fze" role="alert">
                                <strong><i class="bi bi-emoji-frown me-3"></i>${errorMessages}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        `);
                    setTimeout(() => {
                        $('#update-placement-modal .btn-close').click();
                    }, 2000);
                }
            });
        });

        $(document).on('submit', '.member-delete', function(e) {
            e.preventDefault();
            let form = $(this);
            let url = form.attr('action');

            $.ajax({
                url: url,
                type: "DELETE",
                data: form.serialize(),
                success: function(response) {
                    $('.show-member-content-view-data').html(`
                            <div class="alert alert-danger fze text-center alert-dismissible fade show" role="alert">
                                <strong>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        `);
                    fetchMemberContent();
                },
                error: function(response) {
                    $('.show-member-content-view-data').html(`
                            <div class="alert alert-danger fze text-center alert-dismissible fade show" role="alert">
                                <strong>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        `);
                }
            });
        });

        $(document).on('click', '.update-member-tr', function() {
            const memberName = $(this).closest('tr').find('td').eq(0).text().trim();
            $('#update-member-modal-firstinput').val(memberName);
            const MemberId = $(this).data('id');
            $('#update-member-modal').data('id', MemberId);
        });

        $('#update-member-modal-form').on('submit', function(e) {
            e.preventDefault();
            let formData = new FormData(this);
            const MemberId = $('#update-member-modal').data('id');
            $.ajax({
                url: "{{ route('update-member-content', ['id' => '__ID__']) }}".replace('__ID__', MemberId),
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.status == 'success') {
                        $('#update-member-modal').find('.update-member-modal-result').html(`
                                <div class="alert alert-success alert-dismissible fade show text-center fze" role="alert">
                                    <strong><i class="bi bi-emoji-smile me-3"></i>${response.message}</strong>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            `);
                        fetchMemberContent();
                        $('#update-member-modal-form')[0].reset();
                        setTimeout(() => {
                            $('#update-member-modal .btn-close').click();
                        }, 2000);
                    }
                },
                error: function(xhr, status, error) {
                    let errors = xhr.responseJSON.errors;
                    let errorMessages = '';
                    for (var key in errors) {
                        if (errors.hasOwnProperty(key)) {
                            errorMessages += errors[key];
                        }
                    }
                    $('#update-member-modal').find('.update-member-modal-result').html(`
                            <div class="alert alert-info alert-dismissible fade show text-center fze" role="alert">
                                <strong><i class="bi bi-emoji-frown me-3"></i>${errorMessages}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        `);
                    setTimeout(() => {
                        $('#update-member-modal .btn-close').click();
                    }, 2000);
                }
            });
        });

        $(document).on('submit', '.testimonial-delete', function(e) {
            e.preventDefault();
            let form = $(this);
            let url = form.attr('action');
            $.ajax({
                url: url,
                type: 'DELETE',
                data: form.serialize(),
                success: function(response) {
                    fetchTestimonialsContent();
                },
                error: function() {}
            });
        });

        $(document).on('submit', '.blogs-delete', function(e) {
            e.preventDefault();
            let form = $(this);
            let url = form.attr('action');

            $.ajax({
                url: url,
                type: "DELETE",
                data: form.serialize(),
                success: function(response) {
                    $('.show-blogs-content-view-data').html(`
                            <div class="alert alert-danger fze text-center alert-dismissible fade show" role="alert">
                                <strong>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        `);
                    fetchBlogsContent();
                },
                error: function(response) {
                    $('.show-blogs-content-view-data').html(`
                            <div class="alert alert-danger fze text-center alert-dismissible fade show" role="alert">
                                <strong>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        `);
                }
            });
        });

        $(document).on('click', '.update-testimonial-tr', function() {
            $('#update-testimonial-name').val($(this).data('name'));
            $('#update-testimonial-designation').val($(this).data('designation'));
            $('#update-testimonial-review').val($(this).data('review'));
            $('#update-testimonial-rating').val($(this).data('rating'));
            $('#update-testimonial-modal').data('id', $(this).data('id'));
        });

        $(document).on('click', '.update-blogs-tr', function() {
            const BlogImg = $(this).data('id');
            $('#update-blog-modal').data('id', BlogImg);
            $.get('{{ route("fetch-blog-content") }}', function(response) {
                const blog = response.find(b => b.id == BlogImg);
                if (blog) {
                    $('#update-blog-modal-firstinput').val(blog.blog_title || '');
                    if (updateBlogQuill) {
                        updateBlogQuill.root.innerHTML = blog.blog_content || '';
                    }
                }
            });
        });

        $('#update-testimonial-modal-form').on('submit', function(e) {
            e.preventDefault();
            let formData = new FormData(this);
            const testimonialId = $('#update-testimonial-modal').data('id');
            const $resultBox = $('#update-testimonial-modal-form').find('.update-testimonial-modal-result');
            $.ajax({
                url: '{{ route("update-testimonial-content", ["id" => "__ID__"]) }}'.replace('__ID__', testimonialId),
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.status === 'success') {
                        $resultBox.html(`
                            <div class="alert alert-success alert-dismissible fade show text-center fze" role="alert">
                                <strong><i class="bi bi-emoji-smile me-2"></i>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>`);
                        fetchTestimonialsContent();
                        $('#update-testimonial-modal-form')[0].reset();
                        setTimeout(() => { $('#update-testimonial-modal .btn-close').click(); }, 2000);
                    } else {
                        $resultBox.html(`
                            <div class="alert alert-danger alert-dismissible fade show text-center fze" role="alert">
                                <strong><i class="bi bi-exclamation-triangle me-2"></i>${response.message || 'Update failed.'}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>`);
                    }
                },
                error: function(xhr) {
                    let errorMessages = '';
                    const json = xhr.responseJSON;
                    if (json && json.errors) {
                        for (var key in json.errors) {
                            if (json.errors.hasOwnProperty(key)) errorMessages += json.errors[key] + ' ';
                        }
                    } else if (json && json.message) {
                        errorMessages = json.message;
                    } else {
                        errorMessages = 'An unexpected error occurred.';
                    }
                    $resultBox.html(`
                        <div class="alert alert-danger alert-dismissible fade show text-center fze" role="alert">
                            <strong><i class="bi bi-emoji-frown me-2"></i>${errorMessages.trim()}</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>`);
                }
            });
        });

        $('#update-blog-modal-form').on('submit', function(e) {
            e.preventDefault();
            $('#update-blog-modal-thirdinput').val(updateBlogQuill.root.innerHTML);
            let formData = new FormData(this);
            const MemberId = $('#update-blog-modal').data('id');
            $.ajax({
                url: "{{ route('update-blog-content', ['id' => '__ID__']) }}".replace('__ID__', MemberId),
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.status == 'success') {
                        $('#update-blog-modal').find('.update-blog-modal-result').html(`
                                <div class="alert alert-success alert-dismissible fade show text-center fze" role="alert">
                                    <strong><i class="bi bi-emoji-smile me-3"></i>${response.message}</strong>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            `);
                        fetchBlogsContent();
                        $('#update-blog-modal-form')[0].reset();
                        setTimeout(() => {
                            $('#update-blog-modal .btn-close').click();
                        }, 2000);
                    }
                },
                error: function(xhr, status, error) {
                    let errors = xhr.responseJSON.errors;
                    let errorMessages = '';
                    for (var key in errors) {
                        if (errors.hasOwnProperty(key)) {
                            errorMessages += errors[key];
                        }
                    }
                    $('#update-blog-modal').find('.update-blog-modal-result').html(`
                            <div class="alert alert-info alert-dismissible fade show text-center fze" role="alert">
                                <strong><i class="bi bi-emoji-frown me-3"></i>${errorMessages}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        `);
                    setTimeout(() => {
                        $('#update-blog-modal .btn-close').click();
                    }, 2000);
                }
            });
        });

        $('#students-navsubmenu').on('click', '.list-group-item', function() {
            $('#students-navsubmenu').hide();
        });
        $('#old-students-navsubmenu').on('click', '.list-group-item', function() {
            $('#old-students-navsubmenu').hide();
        });
        $('#student-22-26-navsubmenu').on('click', '.list-group-item', function() {
            $('#student-22-26-navsubmenu').hide();
        });
        $('#academics-navsubmenu').on('click', '.list-group-item', function() {
            $('#academics-navsubmenu').hide();
        });
        $('#institutes-navsubmenu').on('click', '.list-group-item', function() {
            $('#institutes-navsubmenu').hide();
        });
        $('#passout-students-navsubmenu').on('click', '.list-group-item', function() {
            $('#passout-students-navsubmenu').hide();
        });

        $('.online-application-view-data .list-group').find('.list-group-item').on('click', function() {
            $(this).siblings().removeClass('student-application-list').addClass('bg-transparent');
            $(this).removeClass('bg-transparent').addClass('student-application-list');
        });

        // Reset both forms and show personal details when clicking personal details tab
        $(document).on('click', '.online-application-view-data .list-group .personal-details-li', function() {
            $('#personal-details-form-show')[0].reset();
            $('#personal-details-form-show .personal-details-form-show-result').html('');
            $('#academic-basic-details-form-view')[0].reset();
            $('#academic-basic-details-form-view .academic-basic-details-form-view-result').html('');
            $('#academic-basic-details-form-view').show();
            $('#academic-admission-result').remove();
            $('.online-application-view-data .col-md-9 .personal-details-form').show();
            $('.online-application-view-data .col-md-9 .academic-details-form').hide();
            $('.online-application-view-data .list-group .personal-details-li').siblings().removeClass('student-application-list').addClass('bg-transparent');
            $('.online-application-view-data .list-group .personal-details-li').removeClass('bg-transparent').addClass('student-application-list');
        });

        // Reset forms and show personal details when clicking admission form nav
        $(document).on('click', '.nav-online-application', function() {
            setTimeout(function() {
                $('#personal-details-form-show')[0].reset();
                $('#personal-details-form-show .personal-details-form-show-result').html('');
                $('#academic-basic-details-form-view')[0].reset();
                $('#academic-basic-details-form-view .academic-basic-details-form-view-result').html('');
                $('#academic-basic-details-form-view').show();
                $('#academic-admission-result').remove();
                $('.online-application-view-data .col-md-9 .personal-details-form').siblings().hide();
                $('.online-application-view-data .col-md-9 .personal-details-form').show();
                $('.online-application-view-data .list-group .personal-details-li').siblings().removeClass('student-application-list').addClass('bg-transparent');
                $('.online-application-view-data .list-group .personal-details-li').removeClass('bg-transparent').addClass('student-application-list');
            }, 100);
        });

        $('.online-application-view-data .col-md-9 .personal-details-form').siblings().hide();

        function studentapplicationBody(StudentListLi, StudentListViewForm) {
            $(StudentListLi).on('click', function() {
                $(StudentListViewForm).siblings().hide();
                $(StudentListViewForm).show();
            });
        }

        studentapplicationBody('.online-application-view-data .list-group .personal-details-li', '.online-application-view-data .personal-details-form');
        studentapplicationBody('.online-application-view-data .list-group .academic-details-li', '.online-application-view-data .academic-details-form');

        $(document).find('.class-tenthdetails-form, .class-twelvethdetails-form, .professional-course-form').hide();
        // Old-student / 22-26 admission academic sections use toggle buttons
        // (the online admission form shows its sections via #admin-last-qualification
        // instead — it has no buttons). Keep the buttons visible and wire the toggles.
        $(document).on('click', '.class-tenthdetails', function() {
            $(this).next('.class-tenthdetails-form').slideToggle();
        });
        $(document).on('click', '.class-twelvethdetails', function() {
            $(this).next('.class-twelvethdetails-form').slideToggle();
        });
        $(document).on('click', '.professional-course', function() {
            $(this).next('.professional-course-form').slideToggle();
        });

        function updateAdminAcademicFields() {
            const lastQualification = $('#admin-last-qualification').val();
            // Scope to the online admission view only — the old-student / 22-26
            // admission forms have their own toggle buttons and must not be hidden
            // when the online admission's qualification select changes.
            const scope = '.online-application-view-data';
            const $tenth = $(scope + ' .class-tenthdetails-form');
            const $twelfth = $(scope + ' .class-twelvethdetails-form');
            const $diploma = $(scope + ' .professional-course-form');
            const $master = $(scope + ' .master-course-form');

            $tenth.hide().find('input').prop('required', false);
            $twelfth.hide().find('input').prop('required', false);
            $diploma.hide().find('input').prop('required', false);
            $master.hide().find('input').prop('required', false);

            const level = (typeof eligibilityLevels !== 'undefined' && eligibilityLevels[lastQualification]) ? eligibilityLevels[lastQualification] : 0;
            if (level >= 1) $tenth.show().find('input').prop('required', true);
            if (level === 2 || level === 3 || level === 5) $twelfth.show().find('input').prop('required', true);

            // Level 3 → Diploma / Graduate, Level 4 → Diploma, Level 5 → Graduation + Master
            if (level === 5) {
                $('#admin-professional-heading').text('Graduation Details');
                $diploma.show().find('input').prop('required', true);
                $master.show().find('input').prop('required', true);
            } else if (level >= 3) {
                $('#admin-professional-heading').text(level === 3 ? 'Diploma / Graduate Details' : 'Diploma / Professional Details');
                $diploma.show().find('input').prop('required', true);
            }
        }


        $(document).on('submit', '#academic-pg-details-form-view', function(e) {
            e.preventDefault();
            let PgCollegeorInstitution = $('#academic-pg-details-form-view #applicant-class-professionalinstitution').val();
            let PgUniversityorBoardorCouncil = $('#academic-pg-details-form-view #applicant-class-professionalboard').val();
            let PgFullmarks = $('#academic-pg-details-form-view #applicant-class-professionalfullmarks').val();
            let PgMarksObtained = $('#academic-pg-details-form-view #applicant-class-professionalmarksobtained').val();
            let PgSupportedDocument = $('#academic-pg-details-form-view #applicant-class-professionalsupporteddocument')[0].files[0];
            let formData = new FormData(this);

            if (PgCollegeorInstitution == '' || PgUniversityorBoardorCouncil == "" || PgFullmarks == '' || PgMarksObtained == '' || !PgSupportedDocument) {
                $('#academic-pg-details-form-view .academic-pg-details-form-view-result').html(`

                        <div class="alert alert-danger alert-dismissible fze text-center fade show" role="alert">
                            <strong>All fields are required!</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>

                    `);

                setTimeout(() => {
                    $('#academic-pg-details-form-view .btn-close').click();
                }, 2000);
            }

            $.post({
                url: "{{ route('add-student-academic-pg-details') }}",
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.status == 'success') {
                        $('#academic-pg-details-form-view').find('.academic-pg-details-form-view-result').html(`

                            <div class="alert alert-success alert-dismissible fade show text-center fze" role="alert">
                                <strong><i class="bi bi-emoji-smile me-3"></i>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>

                            `);

                        setTimeout(() => {
                            $('#academic-pg-details-form-view .btn-close').click();
                        }, 2000);
                    }

                },
                error: function(xhr, status, error) {
                    let errors = xhr.responseJSON.errors;
                    let errorMessages = '';
                    for (var key in errors) {
                        if (errors.hasOwnProperty(key)) {
                            errorMessages += errors[key];
                        }
                    }
                    $('#academic-pg-details-form-view').find('.academic-pg-details-form-view-result').html(`

                            <div class="alert alert-info alert-dismissible fade show text-center fze" role="alert">
                                <strong><i class="bi bi-emoji-frown me-3"></i>${errorMessages}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>

                        `);

                    setTimeout(() => {
                        $('#academic-pg-details-form-view .btn-close').click();
                    }, 2000);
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
            let applicantCentre = $('#personal-details-form-show #applicant-centre').val();
            let applicantProfile = $('#personal-details-form-show #applicant-profile-img')[0].files[0];
            let applicantAADHAR = $('#personal-details-form-show #applicant-aadhaar-img')[0].files[0];
            let applicantSignature = $('#personal-details-form-show #applicant-signature')[0].files[0];
            let formData = new FormData(this);
            if (!$('input[name="_token"]', this).val()) {
                formData.append('_token', $('meta[name="csrf-token"]').attr('content') || '');
            }

            if (applicantName == "" || applicantFatherName == "" || applicantMotherName == "" || applicantMobileno == "" || applicantEmail == "" || applicantAAdhaarno == "" || applicantCaste == "" || applicantGender == "" || applicantReligion == "" || applicantPhysical == "" || applicantBloodGrp == "" || applicantCourseDepartment == "" || applicantCourse == "" || applicantMonth == "" || applicantSession == "" || applicantNationality == "" || applicantDistrict == "" || applicantVillage == "" || applicantCity == "" || applicantZip == "" || applicantDob == "" || applicantPost == "" || applicantState == "" || applicantCentre == "" || !applicantProfile || !applicantAADHAR || !applicantSignature) {
                $('#personal-details-form-show .personal-details-form-show-result').html(`

                        <div class="alert alert-danger alert-dismissible fze text-center fade show" role="alert">
                            <strong>All fields are required!</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>

                    `);
                showLiveToast('danger', 'Error', 'All fields are required!');
                return;
            }
            if (!/^\d{10}$/.test(applicantMobileno)) {
                $('#personal-details-form-show .personal-details-form-show-result').html(`
                        <div class="alert alert-danger alert-dismissible fze text-center fade show" role="alert">
                            <strong>Mobile number must be exactly 10 digits!</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    `);
                showLiveToast('danger', 'Error', 'Mobile number must be exactly 10 digits!');
                return;
            }
            if (!/^\d{12}$/.test(applicantAAdhaarno)) {
                $('#personal-details-form-show .personal-details-form-show-result').html(`
                        <div class="alert alert-danger alert-dismissible fze text-center fade show" role="alert">
                            <strong>Aadhaar number must be exactly 12 digits!</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    `);
                showLiveToast('danger', 'Error', 'Aadhaar number must be exactly 12 digits!');
                return;
            }
            // Name fields: allow only letters, spaces, dots, hyphens and apostrophes
            var nameRegex = /^[A-Za-z.'\s-]+$/;
            var nameFields = [
                { id: '#personal-details-form-show #applicant-first-name', label: 'Student Name' },
                { id: '#personal-details-form-show #applicant-father-name', label: "Father's Name" },
                { id: '#personal-details-form-show #applicant-mother-name', label: "Mother's Name" }
            ];
            for (var i = 0; i < nameFields.length; i++) {
                var val = $(nameFields[i].id).val().trim();
                if (val && !nameRegex.test(val)) {
                    $('#personal-details-form-show .personal-details-form-show-result').html(
                        '<div class="alert alert-danger alert-dismissible fze text-center fade show" role="alert">' +
                        '<strong>' + nameFields[i].label + ' should contain only letters, spaces, dots, hyphens and apostrophes!</strong>' +
                        '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>'
                    );
                    showLiveToast('danger', 'Error', nameFields[i].label + ' should contain only letters, spaces, dots, hyphens and apostrophes!');
                    return;
                }
            }
            // Age validation: must be 16 or older
            if (applicantDob) {
                var dob = new Date(applicantDob);
                var today = new Date();
                var age = today.getFullYear() - dob.getFullYear();
                var monthDiff = today.getMonth() - dob.getMonth();
                if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < dob.getDate())) {
                    age--;
                }
                if (age < 16) {
                    $('#personal-details-form-show .personal-details-form-show-result').html(`
                            <div class="alert alert-danger alert-dismissible fze text-center fade show" role="alert">
                                <strong>Student must be at least 16 years old!</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        `);
                    showLiveToast('danger', 'Error', 'Student must be at least 16 years old!');
                    return;
                }
            }

            $.ajax({
                type: 'POST',
                url: "{{ route('add-student-personal-details') }}",
                data: formData,
                processData: false,
                contentType: false,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') || $('input[name="_token"]', this).val() || ''
                },
                success: function(response) {
                    if (response.status == 'success') {
                        $('#personal-details-form-show').find('.personal-details-form-show-result').html(`

                            <div class="alert alert-success alert-dismissible fade show text-center fze" role="alert">
                                <strong><i class="bi bi-emoji-smile me-3"></i>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>

                        `);
                        showLiveToast('success', 'Success', response.message);
                        $(document).find('#student-enrollment-no, #student-enrollment-no-two, #student-enrollment-no-three, #student-enrollment-no-four').val(response.enrollment_no || response.application_no);
                        // Switch to academic details tab after personal details saved
                        setTimeout(function() {
                            $('.online-application-view-data .col-md-9 .personal-details-form').hide();
                            $('.online-application-view-data .col-md-9 .academic-details-form').show();
                            $('.online-application-view-data .list-group .academic-details-li').siblings().removeClass('student-application-list').addClass('bg-transparent');
                            $('.online-application-view-data .list-group .academic-details-li').removeClass('bg-transparent').addClass('student-application-list');
                        }, 500);
                    }

                    setTimeout(() => {
                        $('#personal-details-form-show .btn-close').click();
                    }, 2000);
                },
                error: function(xhr, status, error) {
                    let errorMessages = '';
                    if (xhr && xhr.responseJSON) {
                        if (xhr.responseJSON.errors) {
                            Object.keys(xhr.responseJSON.errors).forEach(function(key) {
                                const messageValue = xhr.responseJSON.errors[key];
                                if (Array.isArray(messageValue)) {
                                    errorMessages += messageValue.join(' ');
                                } else {
                                    errorMessages += messageValue;
                                }
                                errorMessages += ' ';
                            });
                        }
                        if (xhr.responseJSON.message) {
                            errorMessages = xhr.responseJSON.message;
                        }
                    }
                    if (!errorMessages && xhr && xhr.responseText) {
                        let body = xhr.responseText;
                        try {
                            const parsed = JSON.parse(body);
                            if (parsed.errors) {
                                Object.keys(parsed.errors).forEach(function(key) {
                                    errorMessages += parsed.errors[key].join(' ');
                                });
                            } else if (parsed.message) {
                                errorMessages = parsed.message;
                            }
                        } catch (e) {
                            errorMessages = body;
                        }
                    }
                    if (!errorMessages) {
                        errorMessages = 'Unable to submit personal details. Please check the form and try again.';
                    }

                    $('#personal-details-form-show').find('.personal-details-form-show-result').html(`

                        <div class="alert alert-danger alert-dismissible fade show text-center fze" role="alert">
                            <strong><i class="bi bi-emoji-frown me-3"></i>${errorMessages.trim()}</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>

                        `);
                    showLiveToast('danger', 'Error', String(errorMessages).replace(/<[^>]*>/g, ' ').replace(/\s+/g, ' ').trim());

                    setTimeout(() => {
                        $('#personal-details-form-show .btn-close').click();
                    }, 2000);
                }
            });
        });
        $(document).on('submit', '#academic-basic-details-form-view', function(e) {
            e.preventDefault();
            let adminLastQualification = $('#academic-basic-details-form-view #admin-last-qualification').val();
            let adminCourseEligibility = $('#admin-selected-course-eligibility').val();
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

            if (!validateAdminAcademicEligibility(adminLastQualification, adminCourseEligibility)) {
                return;
            }            // Determine if 12th is required based on course eligibility level
            var courseLevel = (typeof eligibilityLevels !== 'undefined' && eligibilityLevels[adminCourseEligibility]) ? eligibilityLevels[adminCourseEligibility] : 0;
            var studentLevel = (typeof eligibilityLevels !== 'undefined' && eligibilityLevels[adminLastQualification]) ? eligibilityLevels[adminLastQualification] : 0;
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
                        var successMsg = response.message || '';
                        if (response.approved && response.enrollment_no) {
                            successMsg += '<br><strong>Enrollment No: ' + response.enrollment_no + '</strong>';
                        } else if (response.application_no) {
                            successMsg += '<br><strong>Application No: ' + response.application_no + '</strong>';
                        }
                        if (response.wallet_warning) {
                            successMsg += '<br><small class="text-warning"><i class="bi bi-exclamation-triangle me-1"></i>' + response.wallet_warning + '</small>';
                        }
                        var alertClass = response.approved ? 'alert-success' : 'alert-info';
                        $('#academic-basic-details-form-view').find('.academic-basic-details-form-view-result').html(`

                            <div class="alert ${alertClass} alert-dismissible fade show text-center fze" role="alert">
                                <strong><i class="bi bi-emoji-smile me-3"></i>${successMsg}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>

                            `);
                        var toastMsg = response.approved ? 'Student approved! Enrollment: ' + response.enrollment_no : 'Student saved as pending.';
                        showLiveToast(response.approved ? 'success' : 'info', 'Result', toastMsg);
                        // Show result prominently and hide the academic form
                        setTimeout(function() {
                            $('#academic-basic-details-form-view').hide();
                            $('#academic-admission-result').remove();
                            var resultHtml = '<div id="academic-admission-result" class="text-center py-4">';
                            resultHtml += '<div class="alert ' + alertClass + ' alert-dismissible fade show fze mx-auto" style="max-width:600px;">';
                            resultHtml += '<strong><i class="bi bi-emoji-smile me-3"></i>' + successMsg + '</strong>';
                            resultHtml += '</div></div>';
                            $('.academic-details-form').append(resultHtml);
                        }, 500);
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
        $(document).on('submit', '#applicant-payment-online', function(e) {
            e.preventDefault();
            let applicantTransactionId = $('#applicant-payment-online #applicant-transaction-id').val();
            let applicantTwSupporteddocument = $('#applicant-payment-online #applicant-transaction-supported-document')[0].files[0];
            let formData = new FormData(this);

            if (applicantTransactionId == "" || !applicantTwSupporteddocument) {
                $('#applicant-payment-online .applicant-transaction-online-show-result').html(`

                        <div class="alert alert-danger alert-dismissible fze text-center fade show" role="alert">
                            <strong>All fields are required!</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>

                    `);
                return;

                setTimeout(() => {
                    $('#applicant-payment-online .btn-close').click();
                }, 2000);
            }

            $.post({
                url: "{{ route('add-applicant-online-payment-details') }}",
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.status == 'success') {
                        $('#applicant-payment-online').find('.applicant-transaction-online-show-result').html(`

                            <div class="alert alert-success alert-dismissible fade show text-center fze" role="alert">
                                <strong><i class="bi bi-emoji-smile me-3"></i>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>

                            `);
                    }

                    setTimeout(() => {
                        $('#applicant-payment-online .btn-close').click();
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
                    $('#applicant-payment-online').find('.applicant-transaction-online-show-result').html(`

                        <div class="alert alert-info alert-dismissible fade show text-center fze" role="alert">
                            <strong><i class="bi bi-emoji-frown me-3"></i>${errorMessages}</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>

                        `);
                }
            });
        });
        $(document).on('submit', '#applicant-payment-offline', function(e) {
            e.preventDefault();
            let applicantTwSupporteddocument = $('#applicant-payment-offline #applicant-transaction-supported-document-offline')[0].files[0];
            let formData = new FormData(this);
            if (!applicantTwSupporteddocument) {
                $('#applicant-payment-offline .applicant-payment-offline-show-result').html(`

                        <div class="alert alert-danger alert-dismissible fze text-center fade show" role="alert">
                            <strong>All fields are required!</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>

                    `);
                return;

                setTimeout(() => {
                    $('#applicant-payment-offline .btn-close').click();
                }, 2000);
            }

            $.post({
                url: "{{ route('add-applicant-offline-payment-details') }}",
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.status == 'success') {
                        $('#applicant-payment-offline').find('.applicant-payment-offline-show-result').html(`

                            <div class="alert alert-success alert-dismissible fade show text-center fze" role="alert">
                                <strong><i class="bi bi-emoji-smile me-3"></i>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>

                            `);
                    }

                    setTimeout(() => {
                        $('#applicant-payment-offline .btn-close').click();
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
                    $('#applicant-payment-offline').find('.applicant-payment-offline-show-result').html(`

                        <div class="alert alert-info alert-dismissible fade show text-center fze" role="alert">
                            <strong><i class="bi bi-emoji-frown me-3"></i>${errorMessages}</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>

                        `);
                }
            });
        });

        $(this).on('click', '.approved-btn', function() {
            let id = $(this).data('id');
            $.post({
                url: "{{ route('approved-online-admission') }}",
                data: {
                    id: id,
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    if (response.status == 200) {
                        $(document).find('.result-online-application-from-website-view').html(`
                            <div class="alert alert-success fze alert-dismissible fade show" role="alert">
                                <strong>${response.message}</strong>
                                <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        `);
                        const toastEl = document.getElementById('liveToast');
                        if (toastEl) {
                            toastEl.querySelector('.heading-toast').textContent = 'Success';
                            toastEl.querySelector('.toast-body').textContent = response.message;
                            const toast = new bootstrap.Toast(toastEl);
                            toast.show();
                        }
                    }
                }
            });
        });
        $(this).on('click', '.reject-btn', function() {
            let id = $(this).data('id');
            $(document).find('#student-online-id').val(id);
        });
        $(this).on('click', '.delete-btn', function() {
            let id = $(this).data('id');
            $.post({
                url: "{{ route('delete-online-admission') }}",
                data: {
                    id: id,
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    if (response.status == 200) {
                        const toastEl = document.getElementById('liveToast');
                        if (toastEl) {
                            toastEl.querySelector('.heading-toast').textContent = 'Success';
                            toastEl.querySelector('.toast-body').textContent = response.message;
                            const toast = new bootstrap.Toast(toastEl);
                            toast.show();
                        }
                    }
                }

            });
        });

        const initializedTables = {};
        function initDataTableOnShow(navSelector, tableSelector) {
            $(document).on('click', navSelector, function() {
                if (!initializedTables[tableSelector]) {
                    $(tableSelector).each(function() {
                        if ($(this).find('tbody tr').length && $(this).find('tbody tr:first td').length > 1) {
                            initializedTables[tableSelector] = $(this).DataTable();
                        }
                    });
                }
            });
        }

        window.loadAdminInstPending = function() {
            const institute = $('#admin-inst-pending-filter').val();
            const session = $('#admin-inst-pending-session').val();
            const search = $('#admin-inst-pending-search').val();
            
            $.get('{{ route("admin-institute-admissions") }}', { 
                institute: institute, 
                search: search, 
                status: 'pending',
                session: session,
                _t: Date.now() // busts browser cache so approved rows vanish without a page reload
            }, function(data) {
                if (!data.length) { 
                    $('#admin-inst-pending-tbody').html('<tr><td colspan="8" class="text-center fze text-muted py-3">No pending applications.</td></tr>'); 
                    return; 
                }
                let html = '';
                data.forEach(function(s, i) {
                    html += '<tr>';
                    html += '<td class="fze">' + (i+1) + '</td>';
                    html += '<td class="fze">' + s.application_no + '</td>';
                    html += '<td class="fze text-capitalize">' + s.applicant_first_name + ' ' + s.applicant_last_name + (s.is_online ? ' <span class="badge bg-info" style="font-size:0.6em;">online</span>' : '') + '</td>';
                    html += '<td class="fze text-capitalize">' + s.institute_name + '</td>';
                    html += '<td class="fze text-capitalize">' + s.applicant_course + '</td>';
                    html += '<td class="fze">' + (s.applicant_course_session || '-') + '</td>';
                    html += '<td class="fze">' + (s.applicant_course_month || '-') + '</td>';
                    html += '<td class="text-center">';
                    html += '<button class="btn btn-sm btn-info fze me-1 view-inst-pending-btn" data-application="' + s.application_no + '" data-enrollment="' + (s.applicant_enrollment_no || '') + '" data-name="' + s.applicant_first_name + ' ' + s.applicant_last_name + '" data-father="' + (s.applicant_father_name || '') + '" data-mother="' + (s.applicant_mother_name || '') + '" data-dob="' + (s.applicant_dob || '') + '" data-gender="' + (s.applicant_gender || '') + '" data-religion="' + (s.applicant_religion || '') + '" data-caste="' + (s.applicant_caste || '') + '" data-blood="' + (s.applicant_blood_grp || '') + '" data-physical="' + (s.applicant_physicallychallenged || '') + '" data-mobile="' + (s.applicant_mobile_no || '') + '" data-email="' + (s.applicant_email_id || '') + '" data-aadhaar-no="' + (s.applicant_aadhaar_no || '') + '" data-address="' + (s.applicant_district || '') + ', ' + (s.applicant_city || '') + ', ' + (s.applicant_state || '') + ' - ' + (s.applicant_zip || '') + '" data-institute="' + s.institute_name + '" data-course="' + s.applicant_course + '" data-session="' + (s.applicant_course_session || '') + '" data-batch="' + (s.applicant_course_month || '') + '" data-year="' + (s.applicant_course_year || '') + '" data-profile="' + (s.applicant_profile || '') + '" data-aadhaar="' + (s.applicant_aadhaar || '') + '" data-signature="' + (s.applicant_signature || '') + '" title="View Details"><i class="bi bi-eye"></i></button>';
                    html += '<button class="btn btn-sm btn-success fze me-1 institute-approved-btn" data-id="' + s.application_no + '"><i class="fa-solid fa-check"></i> Approve</button>';
                    html += '<button class="btn btn-sm btn-warning fze me-1 institute-reject-btn" data-id="' + s.application_no + '" data-bs-toggle="modal" data-bs-target="#reject-institute-studentmodal"><i class="fa-solid fa-xmark"></i> Reject</button>';
                    html += '<button class="btn btn-sm btn-danger fze institute-delete-btn" data-id="' + s.application_no + '"><i class="fa-solid fa-trash"></i></button>';
                    html += '</td></tr>';
                });
                $('#admin-inst-pending-tbody').html(html);
            }).fail(function() { 
                $('#admin-inst-pending-tbody').html('<tr><td colspan="8" class="text-center text-danger fze">Failed to load.</td></tr>'); 
            });
        };

        window.loadAdminInstApproved = function() {
            loadAdmissionApprovedMonths();
            const institute = $('#admin-inst-approved-filter').val();
            const session = $('#admin-inst-approved-session').val();
            const batch = $('#admin-inst-approved-batch').val();
            const search = $('#admin-inst-approved-search').val();
            const month = $('#admin-inst-approved-month-filter').val();
            
            $.get('{{ route("admin-institute-admissions") }}', { 
                institute: institute, 
                search: search, 
                status: 'approved',
                session: session,
                batch: batch,
                month: month,
                _t: Date.now() // busts browser cache
            }, function(data) {
                if (!data.length) { $('#admin-inst-approved-tbody').html('<tr><td colspan="9" class="text-center fze text-muted py-3">No approved applications.</td></tr>'); return; }
                let html = '';
                data.forEach(function(s, i) {
                    html += '<tr>';
                    html += '<td class="fze">' + (i+1) + '</td>';
                    html += '<td class="fze">' + s.application_no + '</td>';
                    html += '<td class="fze">' + s.applicant_enrollment_no + '</td>';
                    html += '<td class="fze text-capitalize">' + s.applicant_first_name + ' ' + s.applicant_last_name + (s.is_online ? ' <span class="badge bg-info" style="font-size:0.6em;">online</span>' : '') + '</td>';
                    html += '<td class="fze text-capitalize">' + s.institute_name + '</td>';
                    html += '<td class="fze text-capitalize">' + s.applicant_course + '</td>';
                    html += '<td class="fze">' + (s.applicant_course_session || '-') + '</td>';
                    html += '<td class="fze">' + (s.applicant_course_month || '-') + '</td>';
                    html += '<td class="text-center">';
                                        html += '<div class="d-flex gap-1 justify-content-center">';
html += '<button class="btn btn-sm btn-info fze view-inst-approved-btn" data-application="' + s.application_no + '" data-enrollment="' + (s.applicant_enrollment_no || '') + '" data-name="' + s.applicant_first_name + ' ' + s.applicant_last_name + '" data-father="' + (s.applicant_father_name || '') + '" data-mother="' + (s.applicant_mother_name || '') + '" data-dob="' + (s.applicant_dob || '') + '" data-gender="' + (s.applicant_gender || '') + '" data-religion="' + (s.applicant_religion || '') + '" data-caste="' + (s.applicant_caste || '') + '" data-blood="' + (s.applicant_blood_grp || '') + '" data-physical="' + (s.applicant_physicallychallenged || '') + '" data-mobile="' + (s.applicant_mobile_no || '') + '" data-email="' + (s.applicant_email_id || '') + '" data-aadhaar-no="' + (s.applicant_aadhaar_no || '') + '" data-address="' + (s.applicant_district || '') + ', ' + (s.applicant_city || '') + ', ' + (s.applicant_state || '') + ' - ' + (s.applicant_zip || '') + '" data-institute="' + s.institute_name + '" data-course="' + s.applicant_course + '" data-session="' + (s.applicant_course_session || '') + '" data-batch="' + (s.applicant_course_month || '') + '" data-year="' + (s.applicant_course_year || '') + '" data-profile="' + (s.applicant_profile || '') + '" data-aadhaar="' + (s.applicant_aadhaar || '') + '" data-signature="' + (s.applicant_signature || '') + '" title="View Details"><i class="bi bi-eye"></i></button>';
                    html += '<a href="/admin/id-card/' + s.applicant_enrollment_no + '" target=\"_blank\" class="btn btn-sm btn-outline-primary fze" title="View ID Card"><i class="bi bi-person-vcard"></i></a>';
                    html += '</div>';
                    html += '</td></tr>';
                });
                $('#admin-inst-approved-tbody').html(html);
            }).fail(function() { $('#admin-inst-approved-tbody').html('<tr><td colspan="9" class="text-center text-danger fze">Failed to load.</td></tr>'); });
        };

        window.loadAdminInstRejected = function() {
            const institute = $('#admin-inst-rejected-filter').val();
            const search = $('#admin-inst-rejected-search').val();
            $.get('{{ route("admin-institute-admissions") }}', { institute: institute, search: search, status: 'rejected', _t: Date.now() }, function(data) { // _t busts browser cache
                if (!data.length) { $('#admin-inst-rejected-tbody').html('<tr><td colspan="7" class="text-center fze text-muted py-3">No rejected applications.</td></tr>'); return; }
                let html = '';
                data.forEach(function(s, i) {
                    html += '<tr>';
                    html += '<td class="fze">' + (i+1) + '</td>';
                    html += '<td class="fze">' + s.application_no + '</td>';
                    html += '<td class="fze text-capitalize">' + s.applicant_first_name + ' ' + s.applicant_last_name + (s.is_online ? ' <span class="badge bg-info" style="font-size:0.6em;">online</span>' : '') + '</td>';
                    html += '<td class="fze text-capitalize">' + s.institute_name + '</td>';
                    html += '<td class="fze text-capitalize">' + s.applicant_course + '</td>';
                    html += '<td class="fze">' + s.applicant_course_session + '</td>';
                    html += '<td class="fze">' + (s.rejected_reason || '-') + '</td>';
                    html += '</tr>';
                });
                $('#admin-inst-rejected-tbody').html(html);
            }).fail(function() { $('#admin-inst-rejected-tbody').html('<tr><td colspan="7" class="text-center text-danger fze">Failed to load.</td></tr>'); });
        }

$('#admin-inst-pending-filter, #admin-inst-pending-session, #admin-inst-pending-search').on('input change', window.loadAdminInstPending);
        $('#admin-inst-approved-filter, #admin-inst-approved-session, #admin-inst-approved-batch, #admin-inst-approved-search, #admin-inst-approved-month-filter').on('input change', window.loadAdminInstApproved);
        $('#admin-inst-rejected-filter, #admin-inst-rejected-search').on('input change', window.loadAdminInstRejected);

        // ── Old Student Institute Applications ──
        // Paginate old-student tables to 10 rows per page (destroy + re-init so it
        // works for AJAX-filled tbody tables as well as server-rendered ones).
        // Exposed on window: the marksheet load functions below live OUTSIDE this
        // ready() block (top-level scope), so they need a global reference.
        window.paginateOldTables = function() {
            $(document).find('table.old-application-student-table, table.old-admin-application-table').each(function() {
                var $t = $(this);
                if ($.fn.DataTable.isDataTable($t[0])) {
                    // DataTables' destroy() restores the tbody to the rows it cached
                    // when it was first initialised — which would wipe out the fresh
                    // rows a reload (e.g. after Approve/Reject) just inserted via
                    // .html(), making the approved row reappear until a full page
                    // refresh. Capture the current (fresh) tbody, destroy, then put
                    // the fresh rows back so the re-init reads the updated data.
                    var $tbody = $t.children('tbody').first();
                    var freshBody = $tbody.html();
                    $t.DataTable().destroy();
                    $t.children('tbody').first().html(freshBody);
                }
                if ($t.find('tbody tr').length && $t.find('tbody tr:first td').length > 1) {
                    // data-dt-search="0" opts a table out of the built-in DataTables search box
                    // (used where a view already has its own server-side search input).
                    var dtSearch = $t.attr('data-dt-search') !== '0';
                    $t.DataTable({ pageLength: 10, ordering: false, lengthChange: false, searching: dtSearch });
                }
            });
        }
        $(document).ready(paginateOldTables);
        $(document).on('click', '.nav-old-students, .nav-admin-old-marksentry, .nav-old-student-marksheet-pending, .nav-old-student-marksheet-approved, .nav-admin-226-marksentry, .nav-student-226-marksheet-pending, .nav-student-226-marksheet-approved', paginateOldTables);

        window.loadOldInstPending = function() {
            const institute = $('#old-inst-pending-filter').val();
            const search = $('#old-inst-pending-search').val();
            $.get('{{ route("admin-old-student-institute-apps") }}', { institute: institute, search: search, status: 'pending', _t: Date.now() }, function(data) { // _t busts browser cache so approved rows vanish without a page reload
                if (!data.length) { $('#old-inst-pending-tbody').html('<tr><td colspan="9" class="text-center fze text-muted py-3">No pending applications.</td></tr>'); paginateOldTables(); return; }
                let html = '';
                data.forEach(function(s, i) {
                    html += '<tr>';
                    html += '<td class="fze">' + (i+1) + '</td>';
                    html += '<td class="fze">' + s.application_no + '</td>';
                    html += '<td class="fze text-capitalize">' + (s.old_name || '') + (s.legacy_clg_admission_id ? ' <span class="badge bg-dark text-white fze ms-1" title="Imported old student">Old</span>' : '') + '</td>';
                    html += '<td class="fze text-capitalize">' + (s.old_centre || '') + '</td>';
                    html += '<td class="fze text-capitalize">' + (s.old_course || '') + '</td>';
                    html += '<td class="fze">' + (s.old_months || '-') + '</td>';
                    html += '<td class="fze">' + (s.old_session || '-') + '</td>';
                    html += '<td class="text-center">';
                    html += '<button class="btn btn-sm btn-info fze me-1 old-inst-view-btn" data-id="' + s.id + '" data-application="' + (s.application_no || '') + '" data-name="' + (s.old_name || '') + '" data-institute="' + (s.old_centre || '') + '" data-course="' + (s.old_course || '') + '" data-session="' + (s.old_session || '') + '" data-enrollment="' + (s.enrollment_no || '') + '" title="View"><i class="bi bi-eye"></i></button>';
                    html += '<button class="btn btn-sm btn-success fze me-1 old-inst-approved-btn" data-id="' + s.id + '"><i class="fa-solid fa-check"></i> Approve</button>';
                    html += '<button class="btn btn-sm btn-warning fze me-1 old-inst-reject-btn" data-id="' + s.id + '"><i class="fa-solid fa-xmark"></i> Reject</button>';
                    html += '</td></tr>';
                });
                $('#old-inst-pending-tbody').html(html);
                paginateOldTables();
            }).fail(function() { $('#old-inst-pending-tbody').html('<tr><td colspan="9" class="text-center text-danger fze">Failed to load.</td></tr>'); });
        };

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

        window.loadOldInstApproved = function() {
            const institute = $('#old-inst-approved-filter').val();
            const legacy = $('#old-inst-approved-legacy').val();
            $.get('{{ route("admin-old-student-institute-apps") }}', { institute: institute, status: 'approved', legacy: legacy, _t: Date.now() }, function(data) { // _t busts browser cache
                if (!data.length) { $('#old-inst-approved-tbody').html('<tr><td colspan="10" class="text-center fze text-muted py-3">No approved applications.</td></tr>'); paginateOldTables(); return; }
                let html = '';
                data.forEach(function(s, i) {
                    // Photo: legacy-imported images live in old_student/ (or old_student_new/), new ones in studentdetails/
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
                    html += '<tr>';
                    html += '<td class="fze text-center">' + (i+1) + '</td>';
                    html += '<td class="fze text-center">' + photoHtml + '</td>';
                    html += '<td class="fze text-capitalize">' + (s.old_name || '') + (s.legacy_clg_admission_id ? ' <span class="badge bg-dark text-white fze ms-1" title="Imported old student">Old</span>' : '') + '</td>';
                    html += '<td class="fze text-capitalize">' + (s.old_fathername || '-') + '</td>';
                    html += '<td class="fze text-center">' + (s.old_dob || '-') + '</td>';
                    html += '<td class="fze">' + (s.enrollment_no || '') + '</td>';
                    html += '<td class="fze text-capitalize">' + (s.old_course || '') + '</td>';
                    html += '<td class="fze text-center">' + (s.old_session || '-') + '</td>';
                    html += '<td class="fze text-center">' + (s.old_months || '-') + '</td>';
                    html += '<td class="text-center">';
                    html += '<button class="btn btn-sm btn-info fze old-inst-view-btn" data-id="' + s.id + '" data-application="' + (s.application_no || '') + '" data-enrollment="' + (s.enrollment_no || '') + '" data-name="' + (s.old_name || '') + '" data-institute="' + (s.old_centre || '') + '" data-course="' + (s.old_course || '') + '" data-session="' + (s.old_session || '') + '" title="View"><i class="bi bi-eye"></i></button>';
                    html += '</td></tr>';
                });
                $('#old-inst-approved-tbody').html(html);
                paginateOldTables();
            }).fail(function() { $('#old-inst-approved-tbody').html('<tr><td colspan="10" class="text-center text-danger fze">Failed to load.</td></tr>'); });
        };

        window.loadOldInstRejected = function() {
            const institute = $('#old-inst-rejected-filter').val();
            const search = $('#old-inst-rejected-search').val();
            $.get('{{ route("admin-old-student-institute-apps") }}', { institute: institute, search: search, status: 'rejected', _t: Date.now() }, function(data) { // _t busts browser cache
                if (!data.length) { $('#old-inst-rejected-tbody').html('<tr><td colspan="7" class="text-center fze text-muted py-3">No rejected applications.</td></tr>'); paginateOldTables(); return; }
                let html = '';
                data.forEach(function(s, i) {
                    html += '<tr>';
                    html += '<td class="fze">' + (i+1) + '</td>';
                    html += '<td class="fze">' + s.application_no + '</td>';
                    html += '<td class="fze text-capitalize">' + (s.old_name || '') + (s.legacy_clg_admission_id ? ' <span class="badge bg-dark text-white fze ms-1" title="Imported old student">Old</span>' : '') + '</td>';
                    html += '<td class="fze text-capitalize">' + (s.old_centre || '') + '</td>';
                    html += '<td class="fze text-capitalize">' + (s.old_course || '') + '</td>';
                    html += '<td class="fze">' + (s.old_session || '') + '</td>';
                    html += '<td class="fze">' + (s.reject_reason || '-') + '</td>';
                    html += '</tr>';
                });
                $('#old-inst-rejected-tbody').html(html);
                paginateOldTables();
            }).fail(function() { $('#old-inst-rejected-tbody').html('<tr><td colspan="7" class="text-center text-danger fze">Failed to load.</td></tr>'); });
        }

        // Debounce so typing in the search box fires one request after a short pause
        // (prevents stale/out-of-order responses while typing fast).
        function debounceOldInst(fn, wait) {
            var t;
            return function() {
                var ctx = this, args = arguments;
                clearTimeout(t);
                t = setTimeout(function() { fn.apply(ctx, args); }, wait || 350);
            };
        }
        $('#old-inst-pending-filter, #old-inst-pending-search').on('input change', debounceOldInst(window.loadOldInstPending));
        $('#old-inst-approved-filter, #old-inst-approved-legacy').on('input change', debounceOldInst(window.loadOldInstApproved));
        $('#old-inst-rejected-filter, #old-inst-rejected-search').on('input change', debounceOldInst(window.loadOldInstRejected));

        // Old Student Approve
        $(document).on('click', '.old-inst-approved-btn', function() {
            let id = $(this).data('id');
            $.post({
                url: '{{ route("admin-old-student-admission-approve") }}',
                data: { id: id, _token: '{{ csrf_token() }}' },
                success: function(response) {
                    if (response.status == 200) {
                        $('.result-old-centre-admission-table').html('<div class="alert alert-success fze alert-dismissible fade show"><strong>' + response.message + '</strong><button type="button" class="btn-close shadow-none" data-bs-dismiss="alert"></button></div>');
                        showLiveToast('success', 'Approved', response.message);
                        window.loadOldInstPending();
                        window.loadOldInstApproved();
                        setTimeout(function() { $('.result-old-centre-admission-table .alert').alert('close'); }, 3000);
                    }
                },
                error: function(xhr) {
                    let msg = 'Something went wrong. Please try again.';
                    if (xhr.responseJSON && xhr.responseJSON.message) msg = xhr.responseJSON.message;
                    $('.result-old-centre-admission-table').html('<div class="alert alert-danger fze alert-dismissible fade show"><strong>' + msg + '</strong><button type="button" class="btn-close shadow-none" data-bs-dismiss="alert"></button></div>');
                    showLiveToast('danger', 'Error', msg);
                    setTimeout(function() { $('.result-old-centre-admission-table .alert').alert('close'); }, 5000);
                }
            });
        });

        // Old Student Reject
        $(document).on('click', '.old-inst-reject-btn', function() {
            let id = $(this).data('id');
            const reason = prompt('Enter rejection reason:');
            if (!reason) return;
            $.ajax({
                url: '{{ route("admin-old-student-admission-reject") }}',
                method: 'POST',
                data: { id: id, val: reason, _token: '{{ csrf_token() }}' },
                success: function(response) {
                    if (response.status === 200) {
                        $('.result-old-centre-admission-table').html('<div class="alert alert-success fze alert-dismissible fade show"><strong>' + response.message + '</strong><button type="button" class="btn-close shadow-none" data-bs-dismiss="alert"></button></div>');
                        showLiveToast('danger', 'Rejected', response.message);
                        window.loadOldInstPending();
                        window.loadOldInstRejected();
                        setTimeout(function() { $('.result-old-centre-admission-table .alert').alert('close'); }, 3000);
                    }
                }
            });
        });

        // ═══════════════ STUDENT 22-26 (mirror of the old-student section) ═══════════════

        // ── Admission form: department → course cascade (academic 22-26 module) ──
        $(document).on('change', '#s226-course-department', function() {
            var val = $(this).val();
            $('#s226-course').empty().html('<option value="">Choose Course</option>');
            $('#s226-months').html('<option value="">Choose Months</option>');
            if (!val) return;
            $.ajax({
                url: "{{ route('academics-22-26-fetch-courses-by-dept') }}",
                method: 'POST',
                data: { _token: '{{ csrf_token() }}', department: val },
                success: function(response) {
                    var courses = (response && response.courses) ? response.courses : [];
                    if (courses.length) {
                        $.each(courses, function(i, c) {
                            $('#s226-course').append('<option value="' + c.course + '" class="text-capitalize main-font fze">' + c.course + '</option>');
                        });
                    } else {
                        $('#s226-course').html('<option value="">No course found</option>');
                    }
                }
            });
        });

        // ── Fee preview (session based — current session → new fee, else allotted old tier) ──
        function fetchAdmin226FeePreview() {
            const course = $('#s226-course').val();
            const session = $('#s226-session').val();
            const centre = $('#s226-centre').val();
            if (!course || !centre) {
                $('#admin-226-fee-preview').hide();
                return;
            }
            $.get("{{ route('admin-student-226-resolve-fee') }}", { course: course, session: session, centre: centre }, function(res) {
                if (res.status === 200) {
                    const amount = '\u20B9' + parseFloat(res.fee).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                    $('#admin-226-fee-preview-amount').text(amount);
                    $('#admin-226-fee-preview-label').text('— ' + (res.fee_label || ''));
                    $('#admin-226-fee-preview').show();
                } else {
                    $('#admin-226-fee-preview').hide();
                }
            }).fail(function() {
                $('#admin-226-fee-preview').hide();
            });
        }

        $(document).on('change', '#s226-course, #s226-session, #s226-centre', function() {
            fetchAdmin226FeePreview();
        });

        // ── Batch months (batch_schedule_22_26) for department + course + session ──
        function loadAdmin226BatchMonths() {
            var dept = $('#s226-course-department').val();
            var course = $('#s226-course').val();
            var session = $('#s226-session').val();
            if (!dept || !course || !session) {
                $('#s226-months').html('<option value="">Choose Months</option>');
                return;
            }
            $.ajax({
                url: "{{ route('admin-student-226-batch-months') }}",
                method: 'GET',
                data: { department: dept, course: course, session: session },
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
        $(document).on('change', '#s226-session, #s226-course', function() { loadAdmin226BatchMonths(); populateYearFromSessionSelect('#s226-session', '#s226-year'); });

        // ── Admission form submit (wallet cut from institute — approved or pending) ──
        $(document).on('submit', '#student-226-admission', function(e) {
            e.preventDefault();
            var form = $(this);
            var s226Mobile = $('#s226-mobile-number').val();
            var s226Aadhaar = $('#s226-aadhaar-no').val();
            if (!/^\d{10}$/.test(s226Mobile)) {
                form.find('.result-student-226-admission').html('<div class="alert alert-danger fze alert-dismissible fade show" role="alert"><strong>Mobile number must be exactly 10 digits!</strong><button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                showLiveToast('danger', 'Error', 'Mobile number must be exactly 10 digits!');
                return;
            }
            if (!/^\d{12}$/.test(s226Aadhaar)) {
                form.find('.result-student-226-admission').html('<div class="alert alert-danger fze alert-dismissible fade show" role="alert"><strong>Aadhaar number must be exactly 12 digits!</strong><button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button></div>');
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
                    form.find('.result-student-226-admission').html('<div class="alert alert-danger fze alert-dismissible fade show" role="alert"><strong>' + s226NameFields[i].label + ' should contain only letters, spaces, dots, hyphens and apostrophes!</strong><button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button></div>');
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
                    form.find('.result-student-226-admission').html('<div class="alert alert-danger fze alert-dismissible fade show" role="alert"><strong>Student must be at least 16 years old. Current age: ' + s226Age + ' years!</strong><button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                    showLiveToast('danger', 'Error', 'Student must be at least 16 years old. Current age: ' + s226Age + ' years!');
                    return;
                }
            }
            $.ajax({
                url: "{{ route('student-226-admission') }}",
                method: 'POST',
                data: new FormData(this),
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.status == 200) {
                        form.trigger('reset');
                        $('#admin-226-fee-preview').hide();
                        const alertClass = response.wallet_warning ? 'alert-warning' : 'alert-success';
                        form.find('.result-student-226-admission').html('<div class="alert ' + alertClass + ' fze alert-dismissible fade show" role="alert">' + response.message + '<button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                        showLiveToast(response.wallet_warning ? 'warning' : 'success', response.wallet_warning ? 'Insufficient Wallet' : 'Success', response.wallet_warning ? (response.message + ' ' + response.wallet_warning) : response.message);
                        // Refresh the marks-entry list so the new student appears there
                        // without a page reload (the table is server-rendered at load).
                        loadAdmin226MarksEntryTable();
                    }
                },
                error: function(xhr) {
                    var message = 'Something went wrong. Please try again.';
                    if (xhr.status === 422) {
                        var errors = xhr.responseJSON.errors;
                        message = '<ul>';
                        for (var key in errors) {
                            if (errors.hasOwnProperty(key)) {
                                message += '<li>' + errors[key][0] + '</li>';
                            }
                        }
                        message += '</ul>';
                    } else if (xhr.responseJSON && xhr.responseJSON.message) {
                        message = xhr.responseJSON.message;
                    }
                    form.find('.result-student-226-admission').html('<div class="alert alert-danger fze alert-dismissible fade show" role="alert">' + message + '<button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                    showLiveToast('danger', 'Error', String(message).replace(/<[^>]*>/g, ' ').replace(/\s+/g, ' ').trim());
                }
            });
        });

        // ── Admin lists: pending ──
        window.loadS226InstPending = function() {
            var institute = $('#s226-inst-pending-filter').val();
            var search = $('#s226-inst-pending-search').val();
            $.get('{{ route("admin-student-226-apps") }}', { institute: institute, search: search, status: 'pending', _t: Date.now() }, function(data) {
                if (!data.length) { $('#s226-inst-pending-tbody').html('<tr><td colspan="9" class="text-center fze text-muted py-3">No pending applications.</td></tr>'); paginateOldTables(); return; }
                var html = '';
                $.each(data, function(i, s) {
                    html += '<tr>';
                    html += '<td class="fze">' + (i+1) + '</td>';
                    html += '<td class="fze">' + s.application_no + '</td>';
                    html += '<td class="fze text-capitalize">' + (s.old_name || '') + (s.legacy_clg_admission_id ? ' <span class="badge bg-dark text-white fze ms-1" title="Imported old student">Old</span>' : '') + '</td>';
                    html += '<td class="fze text-capitalize">' + (s.old_centre || '') + '</td>';
                    html += '<td class="fze text-capitalize">' + (s.old_course || '') + '</td>';
                    html += '<td class="fze">' + (s.old_months || '-') + '</td>';
                    html += '<td class="fze">' + (s.old_session || '-') + '</td>';
                    html += '<td class="text-center">';
                    html += '<button class="btn btn-sm btn-info fze me-1 s226-inst-view-btn" data-id="' + s.id + '" data-application="' + (s.application_no || '') + '" data-enrollment="' + (s.enrollment_no || '') + '" data-name="' + (s.old_name || '') + '" data-institute="' + (s.old_centre || '') + '" data-course="' + (s.old_course || '') + '" data-session="' + (s.old_session || '') + '" data-months="' + (s.old_months || '') + '" data-status="' + (s.status || 'pending') + '" title="View"><i class="bi bi-eye"></i></button>';
                    html += '<button class="btn btn-sm btn-success fze me-1 s226-inst-approved-btn" data-id="' + s.id + '"><i class="fa-solid fa-check"></i> Approve</button>';
                    html += '<button class="btn btn-sm btn-warning fze me-1 s226-inst-reject-btn" data-id="' + s.id + '"><i class="fa-solid fa-xmark"></i> Reject</button>';
                    html += '</td></tr>';
                });
                $('#s226-inst-pending-tbody').html(html);
                paginateOldTables();
            }).fail(function() { $('#s226-inst-pending-tbody').html('<tr><td colspan="9" class="text-center text-danger fze">Failed to load.</td></tr>'); });
        };

        // ── Admin lists: approved (with Old badge + Old Data filter) ──
        window.loadS226InstApproved = function() {
            var institute = $('#s226-inst-approved-filter').val();
            var legacy = $('#s226-inst-approved-legacy').val();
            $.get('{{ route("admin-student-226-apps") }}', { institute: institute, status: 'approved', legacy: legacy, _t: Date.now() }, function(data) {
                if (!data.length) { $('#s226-inst-approved-tbody').html('<tr><td colspan="10" class="text-center fze text-muted py-3">No approved applications.</td></tr>'); paginateOldTables(); return; }
                var html = '';
                $.each(data, function(i, s) {
                    var photoHtml = '';
                    if (s.old_profile_img) {
                        var _pf = s.old_profile_img;
                        var _pfSrc = String(_pf).indexOf('studentdetails/') === 0 ? '/storage/' + _pf : '/storage/old_student/' + _pf;
                        photoHtml = '<img src="' + _pfSrc + '" alt="Photo" class="border" style="width:50px;height:50px;object-fit:cover;" onerror="this.style.display=\'none\';">';
                    } else {
                        photoHtml = '<i class="bi bi-person-circle text-secondary" style="font-size:2.2rem;"></i>';
                    }
                    html += '<tr>';
                    html += '<td class="fze text-center">' + (i+1) + '</td>';
                    html += '<td class="fze text-center">' + photoHtml + '</td>';
                    html += '<td class="fze text-capitalize">' + (s.old_name || '') + (s.legacy_clg_admission_id ? ' <span class="badge bg-dark text-white fze ms-1" title="Imported old student">Old</span>' : '') + '</td>';
                    html += '<td class="fze text-capitalize">' + (s.old_fathername || '-') + '</td>';
                    html += '<td class="fze text-center">' + (s.old_dob || '-') + '</td>';
                    html += '<td class="fze">' + (s.enrollment_no || '') + '</td>';
                    html += '<td class="fze text-capitalize">' + (s.old_course || '') + '</td>';
                    html += '<td class="fze text-center">' + (s.old_session || '-') + '</td>';
                    html += '<td class="fze text-center">' + (s.old_months || '-') + '</td>';
                    html += '<td class="text-center">';
                    html += '<button class="btn btn-sm btn-info fze s226-inst-view-btn" data-id="' + s.id + '" data-application="' + (s.application_no || '') + '" data-enrollment="' + (s.enrollment_no || '') + '" data-name="' + (s.old_name || '') + '" data-institute="' + (s.old_centre || '') + '" data-course="' + (s.old_course || '') + '" data-session="' + (s.old_session || '') + '" data-months="' + (s.old_months || '') + '" data-status="' + (s.status || 'approved') + '" title="View"><i class="bi bi-eye"></i></button>';
                    html += (s.enrollment_no ? '<a href="{{ url("admin/student-22-26/id-card") }}/' + s.enrollment_no + '" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-primary fze ms-1" title="ID Card"><i class="bi bi-person-vcard"></i></a>' : '');
                    html += '</td></tr>';
                });
                $('#s226-inst-approved-tbody').html(html);
                paginateOldTables();
            }).fail(function() { $('#s226-inst-approved-tbody').html('<tr><td colspan="10" class="text-center text-danger fze">Failed to load.</td></tr>'); });
        };

        // ── Admin lists: rejected ──
        window.loadS226InstRejected = function() {
            var institute = $('#s226-inst-rejected-filter').val();
            var search = $('#s226-inst-rejected-search').val();
            $.get('{{ route("admin-student-226-apps") }}', { institute: institute, search: search, status: 'rejected', _t: Date.now() }, function(data) {
                if (!data.length) { $('#s226-inst-rejected-tbody').html('<tr><td colspan="7" class="text-center fze text-muted py-3">No rejected applications.</td></tr>'); paginateOldTables(); return; }
                var html = '';
                $.each(data, function(i, s) {
                    html += '<tr>';
                    html += '<td class="fze">' + (i+1) + '</td>';
                    html += '<td class="fze">' + s.application_no + '</td>';
                    html += '<td class="fze text-capitalize">' + (s.old_name || '') + (s.legacy_clg_admission_id ? ' <span class="badge bg-dark text-white fze ms-1" title="Imported old student">Old</span>' : '') + '</td>';
                    html += '<td class="fze text-capitalize">' + (s.old_centre || '') + '</td>';
                    html += '<td class="fze text-capitalize">' + (s.old_course || '') + '</td>';
                    html += '<td class="fze">' + (s.old_session || '') + '</td>';
                    html += '<td class="fze">' + (s.reject_reason || '-') + '</td>';
                    html += '</tr>';
                });
                $('#s226-inst-rejected-tbody').html(html);
                paginateOldTables();
            }).fail(function() { $('#s226-inst-rejected-tbody').html('<tr><td colspan="7" class="text-center text-danger fze">Failed to load.</td></tr>'); });
        };

        function debounceS226(fn, wait) {
            var t;
            return function() {
                var ctx = this, args = arguments;
                clearTimeout(t);
                t = setTimeout(function() { fn.apply(ctx, args); }, wait || 350);
            };
        }
        $('#s226-inst-pending-filter, #s226-inst-pending-search').on('input change', debounceS226(window.loadS226InstPending));
        $('#s226-inst-approved-filter, #s226-inst-approved-legacy').on('input change', debounceS226(window.loadS226InstApproved));
        $('#s226-inst-rejected-filter, #s226-inst-rejected-search').on('input change', debounceS226(window.loadS226InstRejected));

        $(document).on('click', '.nav-student-226-admission-pending', function() { window.loadS226InstPending(); });
        $(document).on('click', '.nav-student-226-admission-approved', function() { window.loadS226InstApproved(); });
        $(document).on('click', '.nav-student-226-admission-rejected', function() { window.loadS226InstRejected(); });

        // ── Student 22-26 Approve ──
        $(document).on('click', '.s226-inst-approved-btn', function() {
            var id = $(this).data('id');
            $.post({
                url: '{{ route("admin-student-226-admission-approve") }}',
                data: { id: id, _token: '{{ csrf_token() }}' },
                success: function(response) {
                    if (response.status == 200) {
                        $('.result-s226-centre-admission-table').html('<div class="alert alert-success fze alert-dismissible fade show"><strong>' + response.message + '</strong><button type="button" class="btn-close shadow-none" data-bs-dismiss="alert"></button></div>');
                        showLiveToast('success', 'Approved', response.message);
                        window.loadS226InstPending();
                        window.loadS226InstApproved();
                        setTimeout(function() { $('.result-s226-centre-admission-table .alert').alert('close'); }, 3000);
                    }
                },
                error: function(xhr) {
                    var msg = 'Something went wrong. Please try again.';
                    if (xhr.responseJSON && xhr.responseJSON.message) msg = xhr.responseJSON.message;
                    $('.result-s226-centre-admission-table').html('<div class="alert alert-danger fze alert-dismissible fade show"><strong>' + msg + '</strong><button type="button" class="btn-close shadow-none" data-bs-dismiss="alert"></button></div>');
                    showLiveToast('danger', 'Error', msg);
                    setTimeout(function() { $('.result-s226-centre-admission-table .alert').alert('close'); }, 5000);
                }
            });
        });

        // ── Student 22-26 Reject ──
        $(document).on('click', '.s226-inst-reject-btn', function() {
            var id = $(this).data('id');
            var reason = prompt('Enter rejection reason:');
            if (!reason) return;
            $.ajax({
                url: '{{ route("admin-student-226-admission-reject") }}',
                method: 'POST',
                data: { id: id, val: reason, _token: '{{ csrf_token() }}' },
                success: function(response) {
                    if (response.status === 200) {
                        $('.result-s226-centre-admission-table').html('<div class="alert alert-success fze alert-dismissible fade show"><strong>' + response.message + '</strong><button type="button" class="btn-close shadow-none" data-bs-dismiss="alert"></button></div>');
                        showLiveToast('danger', 'Rejected', response.message);
                        window.loadS226InstPending();
                        window.loadS226InstRejected();
                        setTimeout(function() { $('.result-s226-centre-admission-table .alert').alert('close'); }, 3000);
                    }
                }
            });
        });

        // ── Student 22-26 View Details (full modal via AJAX — same as old student) ──
        $(document).on('click', '.s226-inst-view-btn', function() {
            var id = $(this).data('id');
            $('#instS226StudentViewModal').modal('show');
            $('#inst-s226-student-modal-body-content').hide();
            $('#inst-s226-student-modal-loading').show();

            $.get('{{ route("admin-student-226-details", "") }}/' + id, function(response) {
                if (response.status === 200) {
                    var s = response.student;

                    if (s.old_profile_img) {
                        var _pfImg = $('#inst-s226-view-std-profile-img');
                        delete _pfImg[0].dataset.fb; // reset fallback state (persistent modal img reused across opens)
                        _pfImg.attr('src', oldStuFileUrl(s.old_profile_img)).show();
                        _pfImg.off('error').on('error', function() { oldStuImgFallback(this, s.old_profile_img); });
                    } else {
                        $('#inst-s226-view-std-profile-img').hide();
                    }

                    $('#inst-s226-view-std-name').text(s.old_name || '—');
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

                    // Academic details (Class 10 / 12 / Professional) — same as old student modal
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

                    $('#inst-s226-student-modal-loading').hide();
                    $('#inst-s226-student-modal-body-content').show();
                } else {
                    $('#inst-s226-student-modal-loading').hide();
                    $('#inst-s226-student-modal-body-content').show();
                }
            }).fail(function() {
                $('#inst-s226-student-modal-loading').html('<div class="alert alert-danger fze text-center m-4">Failed to load student 22-26 details.</div>');
            });
        });

        // ── Syllabus: load + filters (raw clg_subject table) ──
        function loadS226Subjects(page) {
            page = page || 1;
            var search = $('#s226-subject-search').val() || '';
            var dept = $('#s226-subject-dept-filter').val() || '';
            var course = $('#s226-subject-course-filter').val() || '';
            var term = $('#s226-subject-term-filter').val() || '';
            var tbody = $('#s226-subjects-tbody');
            var empty = $('#s226-subjects-empty');
            tbody.html('<tr><td colspan="8" class="text-center fze py-3"><div class="spinner-border spinner-border-sm text-primary me-2"></div>Loading...</td></tr>');
            empty.hide();
            $.ajax({
                url: '{{ route("admin-student-226-subjects") }}',
                type: 'GET',
                data: { page: page, per_page: 20, search: search, department: dept, course: course, term: term },
                success: function(res) {
                    tbody.empty();
                    if (res.data && res.data.length > 0) {
                        $.each(res.data, function(i, item) {
                            tbody.append(
                                '<tr>' +
                                '<td class="fze main-font text-center">' + item.id + '</td>' +
                                '<td class="fze main-font">' + (item.subject || 'N/A') + '</td>' +
                                '<td class="fze main-font text-center">' + (item.subject_code || 'N/A') + '</td>' +
                                '<td class="fze main-font text-capitalize">' + (item.department || 'N/A') + '</td>' +
                                '<td class="fze main-font text-capitalize">' + (item.courseName || 'N/A') + '</td>' +
                                '<td class="fze main-font text-center">' + (item.duration || 'N/A') + '</td>' +
                                '<td class="fze main-font text-center">' + (item.term || 'N/A') + '</td>' +
                                '<td class="fze main-font text-center">' +
                                    '<button class="btn btn-sm btn-info fze s226-subject-view-btn" data-subject="' + (item.subject || '') + '" data-code="' + (item.subject_code || '') + '" data-course="' + (item.courseName || '') + '" data-term="' + (item.term || '') + '" data-marks="' + ((item.theory_maximum_marks || 0) + ' / ' + (item.practical_maximum_marks || 0)) + '" data-topic="' + (item.topic || '') + '" title="View"><i class="bi bi-eye"></i></button>' +
                                '</td>' +
                                '</tr>'
                            );
                        });
                        var totalPages = res.last_page || 1;
                        var currentPage = res.current_page || 1;
                        var pagination = '<nav><ul class="pagination pagination-sm">';
                        pagination += '<li class="page-item ' + (currentPage <= 1 ? 'disabled' : '') + '"><a class="page-link fze s226-subjects-page-link" href="javascript:void(0)" data-page="' + (currentPage - 1) + '">&laquo;</a></li>';
                        for (var p = 1; p <= totalPages; p++) {
                            pagination += '<li class="page-item ' + (p === currentPage ? 'active' : '') + '"><a class="page-link fze s226-subjects-page-link" href="javascript:void(0)" data-page="' + p + '">' + p + '</a></li>';
                        }
                        pagination += '<li class="page-item ' + (currentPage >= totalPages ? 'disabled' : '') + '"><a class="page-link fze s226-subjects-page-link" href="javascript:void(0)" data-page="' + (currentPage + 1) + '">&raquo;</a></li>';
                        pagination += '</ul></nav>';
                        $('#s226-subjects-pagination').html(pagination);
                        empty.hide();
                    } else {
                        $('#s226-subjects-pagination').empty();
                        empty.show();
                    }
                }
            });
        }

        $(document).on('click', '.s226-subjects-page-link', function() {
            var page = $(this).data('page');
            if (!page || $(this).parent().hasClass('disabled')) return;
            loadS226Subjects(page);
        });

        function loadS226SubjectFilters() {
            // Department filter from the academic 22-26 module
            $.get('{{ route("academics-22-26-fetch-departments") }}', function(res) {
                var html = '<option value="">-- All Departments --</option>';
                $.each(res, function(i, item) {
                    if (item.department) {
                        html += '<option value="' + item.department + '">' + item.department + '</option>';
                    }
                });
                $('#s226-subject-dept-filter').html(html);
            });
            // Term filter from distinct terms in clg_subject
            $.get('{{ route("admin-student-226-subjects") }}', { per_page: 500 }, function(res) {
                var terms = {};
                if (res.data && res.data.length > 0) {
                    $.each(res.data, function(i, item) {
                        if (item.term) terms[item.term] = true;
                    });
                    var html = '<option value="">-- All Terms --</option>';
                    $.each(Object.keys(terms).sort(), function(i, t) {
                        html += '<option value="' + t + '">' + t + '</option>';
                    });
                    $('#s226-subject-term-filter').html(html);
                }
            });
        }

        function loadS226SubjectCourseFilter(dept) {
            var $course = $('#s226-subject-course-filter');
            $course.html('<option value="">-- Select Department First --</option>').prop('disabled', true);
            if (!dept) return;
            $.post('{{ route("academics-22-26-fetch-courses-by-dept") }}', { _token: '{{ csrf_token() }}', department: dept }, function(res) {
                var courses = (res && res.courses) ? res.courses : [];
                if (!courses.length) return;
                var html = '<option value="">-- All Courses --</option>';
                $.each(courses, function(i, c) {
                    html += '<option value="' + c.course + '">' + c.course + '</option>';
                });
                $course.html(html).prop('disabled', false);
            });
        }

        $(document).on('click', '.nav-student-226-syllabus', function() {
            loadS226SubjectFilters();
            loadS226SubjectCourseFilter('');
            loadS226Subjects(1);
        });
        $(document).on('change', '#s226-subject-dept-filter', function() {
            loadS226SubjectCourseFilter($(this).val());
            loadS226Subjects(1);
        });
        $(document).on('change', '#s226-subject-course-filter', function() { loadS226Subjects(1); });
        $(document).on('change', '#s226-subject-term-filter', function() { loadS226Subjects(1); });
        var s226SubjectSearchTimer;
        $(document).on('keyup', '#s226-subject-search', function() {
            clearTimeout(s226SubjectSearchTimer);
            s226SubjectSearchTimer = setTimeout(function() { loadS226Subjects(1); }, 500);
        });

        // ── Syllabus: add modal (department + course from academic 22-26) ──
        $('#s226-syllabus-add-btn').on('click', function() {
            $('#s226-syllabus-add-form')[0].reset();
            $('#s226-syllabus-add-form .s226-syllabus-add-result').html('');
            $.get('{{ route("academics-22-26-fetch-departments") }}', function(res) {
                var html = '<option value="">-- Select Department --</option>';
                $.each(res, function(i, item) {
                    if (item.department) {
                        html += '<option value="' + item.department + '">' + item.department + '</option>';
                    }
                });
                $('#s226-syllabus-dept').html(html);
                $('#s226-syllabus-course').html('<option value="">-- Select Department First --</option>').prop('disabled', true);
            });
        });

        $(document).on('change', '#s226-syllabus-dept', function() {
            var dept = $(this).val();
            var $course = $('#s226-syllabus-course');
            $course.html('<option value="">-- Select Course --</option>').prop('disabled', true);
            if (!dept) return;
            $.post('{{ route("academics-22-26-fetch-courses-by-dept") }}', { _token: '{{ csrf_token() }}', department: dept }, function(res) {
                var courses = (res && res.courses) ? res.courses : [];
                if (!courses.length) return;
                var html = '<option value="">-- Select Course --</option>';
                $.each(courses, function(i, c) {
                    html += '<option value="' + c.id + '">' + c.course + '</option>';
                });
                $course.html(html).prop('disabled', false);
            });
        });

        $(document).on('click', '#s226-syllabus-save-btn', function() {
            var btn = $(this);
            var form = $('#s226-syllabus-add-form')[0];
            var result = $('#s226-syllabus-add-form .s226-syllabus-add-result');
            result.html('');
            if (!$('#s226-syllabus-dept').val() || !$('#s226-syllabus-course').val() || !$('input[name="subject"]', form).val()) {
                result.html('<div class="alert alert-danger fze py-2"><strong>Department, course and subject name are required.</strong></div>');
                return;
            }
            btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>Saving...');
            $.ajax({
                url: '{{ route("admin-student-226-subject-add") }}',
                method: 'POST',
                data: new FormData(form),
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.status === 200) {
                        result.html('<div class="alert alert-success fze alert-dismissible fade show py-2"><strong>' + response.message + '</strong><button type="button" class="btn-close shadow-none" data-bs-dismiss="alert"></button></div>');
                        $('#s226-syllabus-add-form')[0].reset();
                        setTimeout(function() {
                            var modalEl = document.getElementById('s226-syllabus-add-modal');
                            if (modalEl) {
                                var modal = bootstrap.Modal.getInstance(modalEl);
                                if (modal) modal.hide();
                            }
                            loadS226Subjects(1);
                            loadS226SubjectFilters();
                        }, 1200);
                    }
                },
                error: function(xhr) {
                    var msg = 'Something went wrong.';
                    if (xhr.responseJSON && xhr.responseJSON.message) msg = xhr.responseJSON.message;
                    result.html('<div class="alert alert-danger fze py-2"><strong>' + msg + '</strong></div>');
                },
                complete: function() {
                    btn.prop('disabled', false).html('<i class="bi bi-check-circle me-1"></i>Save Subject');
                }
            });
        });

        // ── Syllabus: view subject topic ──
        $(document).on('click', '.s226-subject-view-btn', function() {
            var b = $(this);
            var html = '<div class="row g-2 fze">';
            html += '<div class="col-md-6"><strong>Subject:</strong> ' + (b.data('subject') || '—') + '</div>';
            html += '<div class="col-md-6"><strong>Code:</strong> ' + (b.data('code') || '—') + '</div>';
            html += '<div class="col-md-6"><strong>Course:</strong> ' + (b.data('course') || '—') + '</div>';
            html += '<div class="col-md-6"><strong>Term:</strong> ' + (b.data('term') || '—') + '</div>';
            html += '<div class="col-md-6"><strong>Marks (Theory/Practical):</strong> ' + (b.data('marks') || '—') + '</div>';
            html += '<div class="col-12 mt-3"><strong>Topic / Syllabus Content:</strong><div class="border rounded-2 p-3 mt-1 bg-light">' + (b.data('topic') || 'Not provided.') + '</div></div>';
            html += '</div>';
            $('#s226-subject-topic-body').html(html);
            var modalEl = document.getElementById('s226-subject-topic-modal');
            if (modalEl) {
                var modal = bootstrap.Modal.getInstance(modalEl);
                if (!modal) modal = new bootstrap.Modal(modalEl);
                modal.show();
            }
        });

        // Old Student View Details — full detail modal (same as institute panel),
        // loaded via AJAX so all fields incl. academic details are shown.
        $(document).on('click', '.old-inst-view-btn', function() {
            var id = $(this).data('id');
            $('#instOldStudentViewModal').modal('show');
            $('#inst-old-student-modal-body-content').hide();
            $('#inst-old-student-modal-loading').show();

            $.get('{{ route("admin-old-student-details", "") }}/' + id, function(response) {
                if (response.status === 200) {
                    var s = response.student;

                    if (s.old_profile_img) {
                        var _pfImg = $('#inst-old-view-std-profile-img');
                        delete _pfImg[0].dataset.fb; // reset fallback state (persistent modal img reused across opens)
                        _pfImg.attr('src', oldStuFileUrl(s.old_profile_img)).show();
                        _pfImg.off('error').on('error', function() { oldStuImgFallback(this, s.old_profile_img); });
                    } else {
                        $('#inst-old-view-std-profile-img').hide();
                    }

                    $('#inst-old-view-std-name').text(s.old_name || '—');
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

        // ─── Academic marksheet cards based on qualification level ─────────
        // Shows Class 10 / 12 / Diploma / Master cards according to the level
        // selected in the student's academic details (derived from course
        // eligibility). Falls back to doc-based display when no level is known.
        function renderAdminAcademicCards(academic) {
            var level = parseInt(academic.level, 10) || 0;

            // No level available → old doc-based behaviour
            if (!level) {
                if (academic.class_ten_doc) {
                    $('#view-class-10-card').show();
                    $('#view-class-10-details').html('<strong>School:</strong> ' + (academic.class_ten_school || '-') + '<br><strong>Board:</strong> ' + (academic.class_ten_board || '-') + '<br><strong>Marks:</strong> ' + (academic.class_ten_marks || '-'));
                    $('#view-class-10-download').attr('href', '{{ asset("storage") }}/' + academic.class_ten_doc);
                    $('#view-class-10-download').show();
                } else {
                    $('#view-class-10-card').hide();
                }
                if (academic.class_tw_doc) {
                    $('#view-class-12-card').show();
                    $('#view-class-12-details').html('<strong>School:</strong> ' + (academic.class_tw_school || '-') + '<br><strong>Board:</strong> ' + (academic.class_tw_board || '-') + '<br><strong>Marks:</strong> ' + (academic.class_tw_marks || '-'));
                    $('#view-class-12-download').attr('href', '{{ asset("storage") }}/' + academic.class_tw_doc);
                    $('#view-class-12-download').show();
                } else {
                    $('#view-class-12-card').hide();
                }
                if (academic.class_professional_doc) {
                    $('#view-class-professional-card').show();
                    $('#view-class-professional-details').html('<strong>Institution:</strong> ' + (academic.class_professional_institution || '-') + '<br><strong>Board:</strong> ' + (academic.class_professional_board || '-') + '<br><strong>Marks:</strong> ' + (academic.class_professional_marks || '-'));
                    $('#view-class-professional-download').attr('href', '{{ asset("storage") }}/' + academic.class_professional_doc);
                    $('#view-class-professional-download').show();
                } else {
                    $('#view-class-professional-card').hide();
                }
                $('#view-master-card').hide();
                return;
            }

            // Level-based display: 10th always, 12th for levels 2/3/5,
            // Diploma for level >= 3, Master for level 5.
            var showTwelfth = level === 2 || level === 3 || level === 5;
            var showDiploma = level >= 3;
            var showMaster = level === 5;

            $('#view-class-10-card').show();
            if (academic.class_ten_doc) {
                $('#view-class-10-details').html('<strong>School:</strong> ' + (academic.class_ten_school || '-') + '<br><strong>Board:</strong> ' + (academic.class_ten_board || '-') + '<br><strong>Marks:</strong> ' + (academic.class_ten_marks || '-'));
                $('#view-class-10-download').attr('href', '{{ asset("storage") }}/' + academic.class_ten_doc).show();
            } else {
                $('#view-class-10-details').html('<span class="text-muted">Not provided</span>');
                $('#view-class-10-download').hide();
            }

            if (showTwelfth) {
                $('#view-class-12-card').show();
                if (academic.class_tw_doc) {
                    $('#view-class-12-details').html('<strong>School:</strong> ' + (academic.class_tw_school || '-') + '<br><strong>Board:</strong> ' + (academic.class_tw_board || '-') + '<br><strong>Marks:</strong> ' + (academic.class_tw_marks || '-'));
                    $('#view-class-12-download').attr('href', '{{ asset("storage") }}/' + academic.class_tw_doc).show();
                } else {
                    $('#view-class-12-details').html('<span class="text-muted">Not provided</span>');
                    $('#view-class-12-download').hide();
                }
            } else {
                $('#view-class-12-card').hide();
            }

            if (showDiploma) {
                $('#view-class-professional-card').show();
                if (academic.class_professional_doc) {
                    $('#view-class-professional-details').html('<strong>Institution:</strong> ' + (academic.class_professional_institution || '-') + '<br><strong>Board:</strong> ' + (academic.class_professional_board || '-') + '<br><strong>Marks:</strong> ' + (academic.class_professional_marks || '-'));
                    $('#view-class-professional-download').attr('href', '{{ asset("storage") }}/' + academic.class_professional_doc).show();
                } else {
                    $('#view-class-professional-details').html('<span class="text-muted">Not provided</span>');
                    $('#view-class-professional-download').hide();
                }
            } else {
                $('#view-class-professional-card').hide();
            }

            if (showMaster) {
                $('#view-master-card').show();
                if (academic.master_doc) {
                    $('#view-master-details').html('<strong>Institution:</strong> ' + (academic.master_institution || '-') + '<br><strong>Board:</strong> ' + (academic.master_board || '-') + '<br><strong>Marks:</strong> ' + (academic.master_marks || '-'));
                    $('#view-master-download').attr('href', '{{ asset("storage") }}/' + academic.master_doc).show();
                } else {
                    $('#view-master-details').html('<span class="text-muted">Not provided</span>');
                    $('#view-master-download').hide();
                }
            } else {
                $('#view-master-card').hide();
            }
        }

        // View Institute Pending Student Details
        $(document).on('click', '.view-inst-pending-btn', function() {
            // Reset modal previews
            $('#view-photo-preview').html('<img id="view-photo" src="" alt="Photo" class="img-fluid rounded" style="max-height:200px;">');
            $('#view-signature-preview').html('<img id="view-signature" src="" alt="Signature" class="img-fluid rounded" style="max-height:100px;">');
            $('#view-photo-download, #view-signature-download, #view-aadhaar-download').show();
            $('.aadhaar-notavail-msg').remove();
            if (window._aadhaarXhr) window._aadhaarXhr.abort();
            var $btn = $(this);
            var enrollment = $btn.data('enrollment') || $btn.data('application');
            
            $('#view-name').text($btn.data('name') || '-');
            $('#view-father').text($btn.data('father') || '-');
            $('#view-mother').text($btn.data('mother') || '-');
            $('#view-dob').text($btn.data('dob') || '-');
            $('#view-gender').text($btn.data('gender') || '-');
            $('#view-religion').text($btn.data('religion') || '-');
            $('#view-caste').text($btn.data('caste') || '-');
            $('#view-blood').text($btn.data('blood') || '-');
            $('#view-physical').text($btn.data('physical') || '-');
            $('#view-mobile').text($btn.data('mobile') || '-');
            $('#view-email').text($btn.data('email') || '-');
            $('#view-aadhaar-no').text($btn.data('aadhaar-no') || '-');
            $('#view-address').text($btn.data('address') || '-');
            $('#view-institute').text($btn.data('institute') || '-');
            $('#view-course').text($btn.data('course') || '-');
            $('#view-session').text($btn.data('session') || '-');
            $('#view-batch').text($btn.data('batch') || '-');
            $('#view-year').text($btn.data("year") || "-");
            
            var profile = $btn.data('profile');
            var signature = $btn.data('signature');
            var aadhaar = $btn.data('aadhaar');
            
            if (profile) {
                var profileUrl = '{{ asset("storage") }}/' + profile;
                $('#view-photo').attr('src', profileUrl)
                    .off('error').on('error', function() {
                        $(this).hide();
                        $('#view-photo-download').hide();
                        $('#view-photo-preview').html('<p class="text-muted fze">Photo not available</p>');
                    });
                $('#view-photo-download').attr('href', profileUrl).show();
                $('#view-photo-preview').show();
            } else {
                $('#view-photo-preview').html('<p class="text-muted fze">No photo uploaded</p>');
            }
            
            if (signature) {
                var signatureUrl = '{{ asset("storage") }}/' + signature;
                $('#view-signature').attr('src', signatureUrl)
                    .off('error').on('error', function() {
                        $(this).hide();
                        $('#view-signature-download').hide();
                        $('#view-signature-preview').html('<p class="text-muted fze">Signature not available</p>');
                    });
                $('#view-signature-download').attr('href', signatureUrl).show();
                $('#view-signature-preview').show();
            } else {
                $('#view-signature-preview').html('<p class="text-muted fze">No signature uploaded</p>');
            }
            
            if (aadhaar) {
                var aadhaarUrl = '{{ asset("storage") }}/' + aadhaar;
                if (window._aadhaarXhr) window._aadhaarXhr.abort();
                window._aadhaarXhr = $.ajax({ url: aadhaarUrl, type: 'HEAD' })
                    .done(function() {
                        $('#view-aadhaar-download').attr('href', aadhaarUrl).show();
                    })
                    .fail(function() {
                        $('#view-aadhaar-download').hide();
                        $('#view-aadhaar-download').closest('.card-body').find('.aadhaar-notavail-msg').remove();
                        $('#view-aadhaar-download').closest('.card-body').append('<p class="text-muted fze mb-0 aadhaar-notavail-msg">Aadhaar not available</p>');
                    });
            } else {
                $('#view-aadhaar-download').hide();
            }
            
            if (enrollment) {
                $.get('{{ url("fetch-academic-details") }}/' + enrollment, function(response) {
                    if (response.status === 200 && response.academic) {
                        renderAdminAcademicCards(response.academic);
                    } else {
                        $('#view-class-10-card, #view-class-12-card, #view-class-professional-card, #view-master-card').hide();
                    }
                }).fail(function() {
                        $('#view-class-10-card, #view-class-12-card, #view-class-professional-card, #view-master-card').hide();
                });
            }
            
            var modal = new bootstrap.Modal(document.getElementById('viewInstPendingModal'));
            modal.show();
        });

        // View Institute Approved Student Details (reuses same modal)
        $(document).on('click', '.view-inst-approved-btn', function() {
            // Reset modal previews
            $('#view-photo-preview').html('<img id="view-photo" src="" alt="Photo" class="img-fluid rounded" style="max-height:200px;">');
            $('#view-signature-preview').html('<img id="view-signature" src="" alt="Signature" class="img-fluid rounded" style="max-height:100px;">');
            $('#view-photo-download, #view-signature-download, #view-aadhaar-download').show();
            $('.aadhaar-notavail-msg').remove();
            if (window._aadhaarXhr) window._aadhaarXhr.abort();
            var $btn = $(this);
            var enrollment = $btn.data('enrollment') || $btn.data('application');
            
            $('#view-name').text($btn.data('name') || '-');
            $('#view-father').text($btn.data('father') || '-');
            $('#view-mother').text($btn.data('mother') || '-');
            $('#view-dob').text($btn.data('dob') || '-');
            $('#view-gender').text($btn.data('gender') || '-');
            $('#view-religion').text($btn.data('religion') || '-');
            $('#view-caste').text($btn.data('caste') || '-');
            $('#view-blood').text($btn.data('blood') || '-');
            $('#view-physical').text($btn.data('physical') || '-');
            $('#view-mobile').text($btn.data('mobile') || '-');
            $('#view-email').text($btn.data('email') || '-');
            $('#view-aadhaar-no').text($btn.data('aadhaar-no') || '-');
            $('#view-address').text($btn.data('address') || '-');
            $('#view-institute').text($btn.data('institute') || '-');
            $('#view-course').text($btn.data('course') || '-');
            $('#view-session').text($btn.data('session') || '-');
            $('#view-batch').text($btn.data('batch') || '-');
            $('#view-year').text($btn.data("year") || "-");
            
            var profile = $btn.data('profile');
            var signature = $btn.data('signature');
            var aadhaar = $btn.data('aadhaar');
            
            if (profile) {
                var profileUrl = '{{ asset("storage") }}/' + profile;
                $('#view-photo').attr('src', profileUrl)
                    .off('error').on('error', function() {
                        $(this).hide();
                        $('#view-photo-download').hide();
                        $('#view-photo-preview').html('<p class="text-muted fze">Photo not available</p>');
                    });
                $('#view-photo-download').attr('href', profileUrl).show();
                $('#view-photo-preview').show();
            } else {
                $('#view-photo-preview').html('<p class="text-muted fze">No photo uploaded</p>');
            }
            
            if (signature) {
                var signatureUrl = '{{ asset("storage") }}/' + signature;
                $('#view-signature').attr('src', signatureUrl)
                    .off('error').on('error', function() {
                        $(this).hide();
                        $('#view-signature-download').hide();
                        $('#view-signature-preview').html('<p class="text-muted fze">Signature not available</p>');
                    });
                $('#view-signature-download').attr('href', signatureUrl).show();
                $('#view-signature-preview').show();
            } else {
                $('#view-signature-preview').html('<p class="text-muted fze">No signature uploaded</p>');
            }
            
            if (aadhaar) {
                var aadhaarUrl = '{{ asset("storage") }}/' + aadhaar;
                if (window._aadhaarXhr) window._aadhaarXhr.abort();
                window._aadhaarXhr = $.ajax({ url: aadhaarUrl, type: 'HEAD' })
                    .done(function() {
                        $('#view-aadhaar-download').attr('href', aadhaarUrl).show();
                    })
                    .fail(function() {
                        $('#view-aadhaar-download').hide();
                        $('#view-aadhaar-download').closest('.card-body').find('.aadhaar-notavail-msg').remove();
                        $('#view-aadhaar-download').closest('.card-body').append('<p class="text-muted fze mb-0 aadhaar-notavail-msg">Aadhaar not available</p>');
                    });
            } else {
                $('#view-aadhaar-download').hide();
            }
            
            if (enrollment) {
                $.get('{{ url("fetch-academic-details") }}/' + enrollment, function(response) {
                    if (response.status === 200 && response.academic) {
                        renderAdminAcademicCards(response.academic);
                    } else {
                        $('#view-class-10-card, #view-class-12-card, #view-class-professional-card, #view-master-card').hide();
                    }
                }).fail(function() {
                        $('#view-class-10-card, #view-class-12-card, #view-class-professional-card, #view-master-card').hide();
                });
            }
            
            var modal = new bootstrap.Modal(document.getElementById('viewInstPendingModal'));
            modal.show();
        });

        // DataTables initialized lazily via initDataTableOnShow below

        $('#reject-online-studentmodal .save-online-reject-reason').on('click', function() {
            const val = $('#reject-online-studentmodal #reject-online-studentreason').val();
            const id = $('#reject-online-studentmodal #student-online-id').val();

            $.ajax({
                url: "{{ route('reject-online-admission') }}",
                method: "POST",
                data: {
                    id: id,
                    val: val,
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    if (response.status === 200) {
                        $('.show-result-online-application').html(`
                                <div class="alert alert-success fze alert-dismissible fade show" role="alert">
                                    <strong>${response.message}</strong>
                                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            `);
                    }
                },
                error: function(xhr) {
                    try {
                        let response = JSON.parse(xhr.responseText);
                        $('.show-result-online-application').html(`
                                <div class="alert alert-danger fze alert-dismissible fade show" role="alert">
                                    <strong>${response.message ?? response.error}</strong>
                                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            `);
                    } catch (e) {
                        $('.show-result-online-application').html(`
                                <div class="alert alert-danger fze alert-dismissible fade show" role="alert">
                                    <strong>Unexpected error occurred</strong>
                                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            `);
                    }
                }
            });
        });

        $(this).on('submit', '#add-course-admin', function(e) {
            e.preventDefault();
            // Sync Quill editors to hidden fields before serializing
            $('#add-programme-overview').val(addProgrammeOverviewQuill.root.innerHTML);
            $('#add-programme-objectives').val(addProgrammeObjectivesQuill.root.innerHTML);
            $('#add-learning-outcomes').val(addLearningOutcomesQuill.root.innerHTML);
            $('#add-career-opportunities').val(addCareerOpportunitiesQuill.root.innerHTML);
            $('#add-employment-sectors').val(addEmploymentSectorsQuill.root.innerHTML);

            $.ajax({
                url: "{{ route('add-course-admin') }}",
                method: "POST",
                data: $(this).serialize(),
                success: function(response) {
                    if (response.status == 200) {
                        $('.course-add-view .result-course-add').html(`
                            <div class="alert alert-success fze alert-dismissible fade show" role="alert">
                                <strong>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        `);
                        // Fixed-position toast so the result is visible even when
                        // the submit button was clicked lower down the page.
                        showLiveToast('success', 'Course Added', response.message);
                        $('#add-course-admin')[0].reset();
                        $('#academic-total-fees').val('');
                        // Clear Quill editors
                        addProgrammeOverviewQuill.root.innerHTML = '';
                        addProgrammeObjectivesQuill.root.innerHTML = '';
                        addLearningOutcomesQuill.root.innerHTML = '';
                        addCareerOpportunitiesQuill.root.innerHTML = '';
                        addEmploymentSectorsQuill.root.innerHTML = '';
                        setTimeout(function() {
                            $('.course-add-view .result-course-add .alert').alert('close');
                        }, 3000);
                    }
                },
                error: function(xhr) {
                    try {
                        const response = JSON.parse(xhr.responseText);
                        let errorMessage = '';

                        if (response.errors) {
                            errorMessage = Object.values(response.errors).flat().join('<br>');
                        } else {
                            errorMessage = response.message || 'Something went wrong.';
                        }

                        $('.course-add-view .result-course-add').html(`
                                <div class="alert alert-danger fze alert-dismissible fade show" role="alert">
                                    <strong>${errorMessage}</strong>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            `);
                        // Fixed-position toast — always visible no matter where
                        // the user is scrolled on the page.
                        showLiveToast('danger', 'Error', errorMessage.replace(/<[^>]*>/g, ' ').replace(/\s+/g, ' ').trim());
                    } catch (e) {
                        $('.course-add-view .result-course-add').html(`
                                <div class="alert alert-danger fze alert-dismissible fade show" role="alert">
                                    <strong>Unexpected error occurred. Please try again later.</strong>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            `);
                        showLiveToast('danger', 'Error', 'Unexpected error occurred. Please try again later.');
                    }
                }
            });
        });
        function calcCourseTotal(scope) {
            let admissionFees    = parseFloat($(scope).find('#academic-admission-fees').val()) || 0;
            let semesterFees     = parseFloat($(scope).find('#academic-semoryearly-fees').val()) || 0;
            let registrationFees = parseFloat($(scope).find('#academic-registration-fees').val()) || 0;
            let semYearCount     = parseFloat($(scope).find('#choose-sem-or-year-count').val()) || 0;
            let total = admissionFees + (semesterFees * semYearCount) + registrationFees;
            $(scope).find('#academic-total-fees').val(total > 0 ? total : '');
        }

        // Add course form — recalculate on fee input OR count select change
        $(document).on('input', '#add-course-admin #academic-admission-fees, #add-course-admin #academic-semoryearly-fees, #add-course-admin #academic-registration-fees', function() {
            calcCourseTotal('#add-course-admin');
        });
        $(document).on('change', '#add-course-admin #choose-sem-or-year-count', function() {
            calcCourseTotal('#add-course-admin');
        });

        // Edit course modal — recalculate on fee input OR count select change
        $(document).on('input', '#update-academic-course-form #academic-admission-fees, #update-academic-course-form #academic-semoryearly-fees, #update-academic-course-form #academic-registration-fees', function() {
            calcCourseTotal('#update-academic-course-form');
        });
        $(document).on('change', '#update-academic-course-form #choose-sem-or-year-count', function() {
            calcCourseTotal('#update-academic-course-form');
        });

        function fetchDepartmentList() {
            $.get("{{ route('fetch-departments') }}", function(response) {
                if (response.status == 200 && response.html) {
                    $('.department-add-view .card.bg-light .card-body').html(response.html);
                }
            });
        }

        $(this).on('submit', '#add-department-admin', function(e) {
            e.preventDefault();
            let form = $(this);
            $.ajax({
                url: "{{ route('add-course-department') }}",
                type: 'POST',
                data: $(this).serialize(),
                success: function(response) {
                    if (response.status == 200) {
                        $('.department-add-view .department-result-view').html(`

                            <div class="alert alert-success fze alert-dismissible fade show" role="alert">
                                <strong>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>

                            `);
                        form.trigger('reset');
                        fetchDepartmentList();
                    }
                },
                error: function(xhr) {
                    try {
                        const response = JSON.parse(xhr.responseText);
                        let errorMessage = '';

                        if (response.errors) {
                            errorMessage = Object.values(response.errors).flat().join('<br>');
                        } else {
                            errorMessage = response.message || 'Something went wrong.';
                        }

                        $('.department-add-view .department-result-view').html(`
                                <div class="alert alert-danger fze alert-dismissible fade show" role="alert">
                                    <strong>${errorMessage}</strong>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            `);
                    } catch (e) {
                        $('.department-add-view .department-result-view').html(`
                                <div class="alert alert-danger fze alert-dismissible fade show" role="alert">
                                    <strong>Unexpected error occurred. Please try again later.</strong>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            `);
                    }
                }
            });
        });

        $(this).on('click', '.edit-department', function() {
            let departmentName = $(this).closest('tr').find('td').eq(0).text();
            let departmentDes = $(this).closest('tr').find('td').eq(1).text();
            let id = $(this).data('id');
            let isVisible = $(this).data('visible');
            let hasSyllabus = $(this).data('has-syllabus');

            $(document).find('#edit-department-form #department-name').val(departmentName);
            $(document).find('#edit-department-form #department-description').val(departmentDes);
            $(document).find('#edit-department-form #id').val(id);
            $(document).find('#edit-department-form #department-is-visible').prop('checked', isVisible == 1);
            $(document).find('#edit-department-form #department-has-syllabus').prop('checked', hasSyllabus == 1);
        });

        $(this).on('submit', '#edit-department-form', function(e) {
            e.preventDefault();
            let form = $(this);
            $.ajax({
                url: "{{ route('update-department') }}",
                method: 'POST',
                data: $(this).serialize(),
                success: function(response) {
                    if (response.status == 200) {
                        $('#edit-department').modal('hide');
                        form.trigger('reset');
                        fetchDepartmentList();
                    }
                },
                error: function(xhr) {
                    try {
                        const response = JSON.parse(xhr.responseText);
                        let errorMessage = '';

                        if (response.errors) {
                            errorMessage = Object.values(response.errors).flat().join('<br>');
                        } else {
                            errorMessage = response.message || 'Something went wrong.';
                        }

                        $('#edit-department-form .view-result-edit-department').html(`
                                <div class="alert alert-danger fze alert-dismissible fade show" role="alert">
                                    <strong>${errorMessage}</strong>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            `);
                    } catch (e) {
                        $('#edit-department-form .view-result-edit-department').html(`
                                <div class="alert alert-danger fze alert-dismissible fade show" role="alert">
                                    <strong>Unexpected error occurred. Please try again later.</strong>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            `);
                    }
                }
            });
        });

        $(this).on('click', '.delete-department', function() {
            if (!confirm('Are you sure you want to delete this department?')) return;
            let id = $(this).data('id');
            $.ajax({
                url: "{{ route('delete-department') }}",
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    id: id
                },
                success: function(response) {
                    if (response.status == 200) {
                        $('.department-add-view .department-result-view').html(`

                            <div class="alert alert-success fze alert-dismissible fade show" role="alert">
                                <strong>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>

                            `);
                        fetchDepartmentList();
                    }
                },
                error: function(xhr) {
                    try {
                        const response = JSON.parse(xhr.responseText);
                        let errorMessage = '';

                        if (response.errors) {
                            errorMessage = Object.values(response.errors).flat().join('<br>');
                        } else {
                            errorMessage = response.message || 'Something went wrong.';
                        }

                        $('.department-add-view .department-result-view').html(`
                                <div class="alert alert-danger fze alert-dismissible fade show" role="alert">
                                    <strong>${errorMessage}</strong>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            `);
                    } catch (e) {
                        $('.department-add-view .department-result-view').html(`
                                <div class="alert alert-danger fze alert-dismissible fade show" role="alert">
                                    <strong>Unexpected error occurred. Please try again later.</strong>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            `);
                    }
                }
            });
        });

        // NOTE: The previous #choose-syllabus-department handler used the unfiltered
        // 'course-fetch' route (returns ALL courses) and raced with the filtered
        // 'courses-for-syllabus' handler below, sometimes showing already-added
        // courses in the Add Syllabus course filter. It has been removed — the
        // handler below (fetchSyllabusCourses → courses-for-syllabus) is the only
        // one and correctly excludes courses that already have a syllabus.

        // ─── Syllabus: Quill for edit modal ───────────────────────────────────
        var syllabusEditQuill;
        $('#edit-syllabus').on('shown.bs.modal', function() {
            if (!syllabusEditQuill) {
                syllabusEditQuill = new Quill('#syllabus-topic-editor', {
                    theme: 'snow',
                    placeholder: 'Enter topic details...',
                    readOnly: true,
                    modules: { toolbar: false }
                });
            }
        });

        function syllabusOrdinal(i) {
            const j=i%10, k=i%100;
            if(j===1&&k!==11) return "st";
            if(j===2&&k!==12) return "nd";
            if(j===3&&k!==13) return "rd";
            return "th";
        }

        function buildYearSemOpts(courseData, $yearSel, $semSel) {
            $yearSel.html('<option value="">Choose Year</option>');
            $semSel.html('<option value="">Choose Semester</option>');
            const type = courseData.choose_sem_or_year;
            const dur  = courseData.choose_duration || '';
            const sem  = parseInt(courseData.choose_sem_or_year_count || 0, 10);
            const isMo = dur.toLowerCase().includes('month');
            const yrs  = isMo ? 0 : parseInt((dur.match(/\d+/)||[0])[0], 10);

            // Populate year options (year-based duration only)
            if (!isMo && yrs > 0) {
                for (let i=1; i<=yrs; i++) { const l=`${i}${syllabusOrdinal(i)} Year`; $yearSel.append(`<option value="${l}">${l}</option>`); }
            }
            // Populate semester options (whenever type is Semester)
            if (type==='Semester' && sem > 0) {
                for (let i=1; i<=sem; i++) { const l=`${i}${syllabusOrdinal(i)} Semester`; $semSel.append(`<option value="${l}">${l}</option>`); }
            }

            // Year dropdown: hide for month-based courses
            if (isMo) $yearSel.closest('.mb-3').hide(); else $yearSel.closest('.mb-3').show();
            // Semester dropdown: hide only when type is Year (not Semester), show for Semester regardless of month/year duration
            if (type === 'Semester') $semSel.closest('.mb-3').show(); else $semSel.closest('.mb-3').hide();
        }

        function fetchSyllabusCourses(dept, $sel, cb, forEdit) {
            var url = forEdit ? "{{ route('course-fetch') }}" : "{{ route('courses-for-syllabus') }}";
            $.ajax({
                url: url, method: 'POST',
                data: { _token: '{{ csrf_token() }}', department: dept },
                success: function(r) {
                    if (!forEdit && r.all_added) {
                        $sel.html('<option value="">All courses added</option>');
                    } else {
                        $sel.html('<option value="">Choose Course</option>');
                        if (r.status==200) $.each(r.course, function(_,v){ $sel.append(`<option value="${v.academic_course_name}">${v.academic_course_name}</option>`); });
                    }
                    if (typeof cb==='function') cb(r.course||[]);
                }
            });
        }

        function fetchSyllabusCourseDetails(name, cb) {
            $.ajax({
                url: "{{ route('duration-fetch') }}", method: 'POST',
                data: { _token: '{{ csrf_token() }}', department: name },
                success: function(r){ if(r.status==200 && r.course && r.course.length) cb(r.course[0]); }
            });
        }

        // ADD syllabus: department change (re-uses existing route above for initial load, this is additional for new form flow)
        $(this).on('change', '#choose-syllabus-department', function() {
            const val = $(this).val();
            $('#choose-course-duration,#choose-course-yearorsemester,#choose-course-hours').val('');
            $('#add-syllabus-admin .choose-syllabus-details').empty();
            $('.choose-syllabus-submit-row').addClass('d-none');
            $('.syllabus-hours-summary').addClass('d-none');
            fetchSyllabusCourses(val, $('#choose-syllabus-course'));
        });

        // ADD syllabus: course change → build subject forms
        $(this).on('change', '#choose-syllabus-course', function() {
            const courseName = $(this).val();
            if (!courseName) return;
            fetchSyllabusCourseDetails(courseName, function(value) {
                $('#choose-course-duration').val(value.choose_duration);
                $('#choose-course-hours').val(value.course_hours || '');
                $('#choose-course-yearorsemester').val(value.choose_sem_or_year);
                $('#add-syllabus-admin .choose-syllabus-details').empty();
                buildSyllabusSubjectForms(value);
                $('.choose-syllabus-submit-row').removeClass('d-none');
                updateSyllabusHoursSummary();
            });
        });

        // ── Syllabus: live theory + practical hours total vs course duration hours ──
        function updateSyllabusHoursSummary() {
            const raw = $('#choose-course-hours').val() || '';
            const required = (raw !== '' && !isNaN(Number(raw))) ? parseInt(raw, 10) : null;
            const $summary = $('.syllabus-hours-summary');
            const $alert = $('#syllabus-hours-summary');
            if (required === null) {
                $summary.addClass('d-none');
                return { valid: true, required: null, total: 0 };
            }
            $summary.removeClass('d-none');
            let total = 0;
            let badText = '';
            let countedAny = false;
            let exemptCount = 0;
            // A component (theory/practical) is exempt from hours when its field
            // is text like "NA"/"Pass/Fail", or the hours field itself is text
            // like "As per norms" — such subjects don't contribute to the total.
            function syllabusHoursNeeded(marksVal, hoursVal) {
                const m = (marksVal || '').trim();
                const h = (hoursVal || '').trim();
                if (m !== '' && isNaN(Number(m))) return false;
                if (h !== '' && isNaN(Number(h))) return false;
                return true;
            }
            $('#add-syllabus-admin .subject-form').each(function() {
                const tm = $(this).find('input[name="syllabus-theory-max-marks[]"]').val();
                const pm = $(this).find('input[name="syllabus-practical-max-marks[]"]').val();
                const t = ($(this).find('input[name="syllabus-theory-max-hours[]"]').val() || '').trim();
                const p = ($(this).find('input[name="syllabus-practical-max-hours[]"]').val() || '').trim();
                if (syllabusHoursNeeded(tm, t)) {
                    if (t === '') badText = badText || 'Please fill theory hours for every subject.';
                    else { total += parseInt(t, 10); countedAny = true; }
                } else {
                    exemptCount++;
                }
                if (syllabusHoursNeeded(pm, p)) {
                    if (p === '') badText = badText || 'Please fill practical hours for every subject.';
                    else { total += parseInt(p, 10); countedAny = true; }
                } else {
                    exemptCount++;
                }
            });
            const naNote = exemptCount > 0 ? ' (NA/text components not counted)' : '';
            let valid = true;
            let html;
            if (badText) {
                valid = false;
                html = '<strong>' + badText + '</strong>';
                $alert.removeClass('alert-success alert-danger').addClass('alert-danger');
            } else if (countedAny && total !== required) {
                valid = false;
                html = '<strong>Total hours: ' + total + ' / ' + required + ' — theory + practical hours must exactly equal the course duration (' + required + ' hours).' + naNote + '</strong>';
                $alert.removeClass('alert-success alert-danger').addClass('alert-danger');
            } else {
                html = countedAny
                    ? '<strong>Total hours: ' + total + ' / ' + required + ' — matches course duration. ✓' + naNote + '</strong>'
                    : '<strong>No hours required — all theory/practical components are NA/text. ✓</strong>';
                $alert.removeClass('alert-success alert-danger').addClass('alert-success');
            }
            $alert.html(html);
            return { valid: valid, required: required, total: total };
        }

        // Recompute the total live whenever hour inputs change
        $(document).on('input', '#add-syllabus-admin input[name="syllabus-theory-max-hours[]"], #add-syllabus-admin input[name="syllabus-practical-max-hours[]"]', function() {
            updateSyllabusHoursSummary();
        });

        function buildSyllabusSubjectForms(value) {
            const type   = value.choose_sem_or_year;
            const dur    = value.choose_duration || '';
            const sem    = parseInt(value.choose_sem_or_year_count || 0, 10);
            const isMo   = dur.toLowerCase().includes('month');
            const yrs    = isMo ? 0 : parseInt((dur.match(/\d+/)||[0])[0], 10);
            const count  = Math.max(1, type==='Semester' ? sem : (type==='Year' ? yrs : 1));

            // Set course short name for subject code generation
            syllabusCourseShortName = value.academic_course_short_name || '';
            syllabusIsMonth = isMo;
            syllabusYearNextSeq = {};
            resetSubjectCounter();
            // Fetch max existing subject code from DB synchronously so counter is ready before forms are built
            if (syllabusCourseShortName && value.academic_course_name) {
                $.ajax({
                    url: '{{ route("syllabus-max-subject-code") }}',
                    data: { course: value.academic_course_name, short_name: syllabusCourseShortName, is_month: isMo ? 1 : 0 },
                    async: false,
                    success: function(r) {
                        if (r.maxes) {
                            // Year-duration course: continue each year's sequence after its max existing code,
                            // e.g. max 102 for year 1 → next is 103; max 201 for year 2 → next is 202
                            $.each(r.maxes, function(year, num) {
                                syllabusYearNextSeq[year] = (num % 100) + 1;
                            });
                        } else {
                            // Month-duration course: continue after the max existing 2-digit code.
                            // updateSubjectCodeForForm increments counter then calls generate(counter)
                            // So to get next code after max, set counter to (max - 1)
                            syllabusSubjectCounter = r.max - 1;
                        }
                    }
                });
            }

            for (let fi=1; fi<=count; fi++) {
                const edId = `syl-add-ed-${Date.now()}-${fi}`;
                const $f = $(`
                    <div class="card border-0 shadow-sm mb-3 subject-form">
                      <div class="card-body"><div class="row">
                        <div class="row mb-2">
                          <div class="col pe-2">
                            <select class="form-select shadow-none main-font fze choose-year" name="syllbus-choose-year[]">
                              <option value="">Choose Year</option>
                            </select>
                          </div>
                          <div class="col">
                            <select class="form-select shadow-none main-font fze choose-semester" name="syllabus-choose-semester[]">
                              <option value="">Choose Semester</option>
                            </select>
                          </div>
                        </div>
                        <div class="col-md-12 mb-2">
                          <label class="form-label text-capitalize main-font fze">Subject Name</label>
                          <input type="text" class="form-control main-font fze shadow-none syllabus-subject-name-input" name="syllabus-subject-name[]" placeholder="Enter Subject Name">
                        </div>
                        <div class="col-md-12 mb-2">
                          <label class="form-label text-capitalize main-font fze">Subject Code <small class="text-muted">(Auto-generated)</small></label>
                          <input type="text" class="form-control main-font fze shadow-none bg-light" name="syllabus-subject-code[]" placeholder="Auto-generated" readonly style="background:#f0f0f0;">
                          <small class="text-muted fze">Auto-generated from course short name + number.</small>
                        </div>
                        
                        <div class="col-md-6 mb-2 pe-1">
                          <label class="form-label text-capitalize main-font fze">Theory Max Marks</label>
                          <input type="text" class="form-control main-font fze shadow-none" name="syllabus-theory-max-marks[]" placeholder="e.g. 100 or Pass/Fail">
                        </div>
                        <div class="col-md-6 mb-2 ps-1">
                          <label class="form-label text-capitalize main-font fze">Theory Max Hours</label>
                          <input type="text" class="form-control main-font fze shadow-none" name="syllabus-theory-max-hours[]" placeholder="e.g. 100 or As per norms">
                        </div>
                        <div class="col-md-6 mb-2 pe-1">
                          <label class="form-label text-capitalize main-font fze">Practical Max Marks</label>
                          <input type="text" class="form-control main-font fze shadow-none" name="syllabus-practical-max-marks[]" placeholder="e.g. 100 or Pass/Fail">
                        </div>
                        <div class="col-md-6 mb-2 ps-1">
                          <label class="form-label text-capitalize main-font fze">Practical Max Hours</label>
                          <input type="text" class="form-control main-font fze shadow-none" name="syllabus-practical-max-hours[]" placeholder="e.g. 100 or As per norms">
                        </div>
                        <div class="col-md-12 mb-3">
                          <label class="form-label text-capitalize main-font fze">Topic</label>
                          <div class="border rounded" style="background:#fff;">
                            <div id="${edId}" style="min-height:150px;"></div>
                          </div>
                          <input type="hidden" class="syl-topic-hidden" name="syllabus-topic[]">
                        </div>
                        <div class="col-md-6 pe-1 mt-1">
                          <button type="button" class="btn btn-success shadow-none border-0 fze w-100 add-subject-btn"><i class="bi bi-plus-circle me-1"></i>Add Subject</button>
                        </div>
                        <div class="col-md-6 ps-1 mt-1">
                          <button type="button" class="btn btn-danger shadow-none border-0 fze w-100 remove-subject-btn"><i class="bi bi-dash-circle me-1"></i>Remove</button>
                        </div>
                      </div></div>
                    </div>`);

                const $yr = $f.find('.choose-year');
                const $sm = $f.find('.choose-semester');

                // Populate year options (only when duration is in years)
                if (!isMo && yrs > 0) {
                    for (let i = 1; i <= yrs; i++) {
                        const l = `${i}${syllabusOrdinal(i)} Year`;
                        $yr.append(`<option value="${l}">${l}</option>`);
                    }
                }

                // Populate semester options (whenever type is Semester, regardless of month/year duration)
                if (type === 'Semester' && sem > 0) {
                    for (let i = 1; i <= sem; i++) {
                        const l = `${i}${syllabusOrdinal(i)} Semester`;
                        $sm.append(`<option value="${l}">${l}</option>`);
                    }
                }

                // Visibility rules:
                // - Year dropdown: hide when duration is in months (no year concept)
                // - Semester dropdown: hide when type is Year (not semester-based)
                if (isMo) {
                    $yr.closest('.col').hide();    // month-based: no year
                } else if (type !== 'Semester') {
                    $sm.closest('.col').hide();    // year-based: no semester
                }

                // Year-duration course: one form per year — pre-select 1st/2nd/... Year so
                // the subject code (GDA-101, GDA-201...) is generated immediately.
                if (!isMo && type === 'Year' && fi <= yrs) {
                    $yr.val(`${fi}${syllabusOrdinal(fi)} Year`);
                }
                // Semester + month-based (e.g. 6 Months, Semester): show only semester
                if (isMo && type !== 'Semester') {
                    $sm.closest('.col').hide();    // month-based + not semester: hide both
                }

                $('#add-syllabus-admin .choose-syllabus-details').append($f);
                new Quill('#'+edId, { theme:'snow', placeholder:'Enter topic...', modules:{toolbar:[[{'header':[1,2,3,false]}],['bold','italic','underline'],[{'list':'ordered'},{'list':'bullet'}],['clean']]} });
                // Auto-generate subject code for this form
                updateSubjectCodeForForm($f);
            }
        }

        // Auto-generate subject code from course short name + increment
        var syllabusSubjectCounter = 0;
        var syllabusCourseShortName = '';
        var syllabusIsMonth = true;   // month-duration course → 2-digit codes (GDA-01); year course → year-prefixed (GDA-101)
        var syllabusYearNextSeq = {}; // year → next sequence number (1-based), used for year-duration courses

        function generateSubjectCode(index, year) {
            if (!syllabusCourseShortName) return '';
            var prefix = syllabusCourseShortName.toUpperCase() + '-';
            if (syllabusIsMonth) {
                var num = String(index + 1).padStart(2, '0');
                return prefix + num;
            }
            // Year-duration course: <short>-<year><seq>, e.g. 1st Year → 101, 102... 2nd Year → 201, 202...
            var y = parseInt(year || 0, 10);
            if (!y) return '';
            return prefix + String(y * 100 + index).padStart(3, '0');
        }

        function resetSubjectCounter() {
            syllabusSubjectCounter = 0;
        }

        function updateSubjectCodeForForm($form) {
            if (syllabusIsMonth) {
                syllabusSubjectCounter++;
                $form.find('input[name="syllabus-subject-code[]"]').val(generateSubjectCode(syllabusSubjectCounter));
                return;
            }
            // Year-duration course: the code depends on the year chosen in this form
            var $year = $form.find('.choose-year');
            var yearMatch = $year.length ? String($year.val() || '').match(/\d+/) : null;
            var y = yearMatch ? parseInt(yearMatch[0], 10) : 0;
            if (!y) {
                // No year picked yet — leave the code blank until the user chooses one
                $form.find('input[name="syllabus-subject-code[]"]').val('');
                return;
            }
            if (!syllabusYearNextSeq[y]) syllabusYearNextSeq[y] = 1;
            $form.find('input[name="syllabus-subject-code[]"]').val(generateSubjectCode(syllabusYearNextSeq[y], y));
            syllabusYearNextSeq[y]++;
        }

        // Year-duration courses: regenerate the code whenever the year dropdown changes
        $(document).on('change', '#add-syllabus-admin .choose-year', function() {
            updateSubjectCodeForForm($(this).closest('.subject-form'));
        });

        $(document).on('input', '.syllabus-subject-name-input', function() {
            // Don't auto-regenerate code on input; code stays as course short name + increment
        });

        $(document).on('click', '.generate-subject-code-btn', function() {
            // Re-generate with current counter value
            updateSubjectCodeForForm($(this).closest('.subject-form'));
        });

        $(document).off('click.sadd').on('click.sadd', '.add-subject-btn', function() {
            const $cur = $(this).closest('.subject-form');
            const edId = `syl-add-ed-${Date.now()}`;
            const $clone = $cur.clone(false);

            $clone.find('input:not([type=hidden])').val('');
            $clone.find('select').val('');
            $clone.find('.ql-toolbar').remove();

            const $editor = $clone.find('[id^="syl-add-ed"]');
            if ($editor.length) {
                $editor
                    .removeClass('ql-container ql-snow')
                    .empty()
                    .attr('id', edId);
            }

            $clone.find('.syl-topic-hidden').val('');
            // Auto-generate subject code for cloned form
            // (month courses get the next 2-digit code; year courses stay blank until a year is chosen)
            updateSubjectCodeForForm($clone);
            $cur.after($clone);
            new Quill('#' + edId, {
                theme: 'snow',
                placeholder: 'Enter topic...',
                modules: {
                    toolbar: [
                        [{ 'header': [1, 2, 3, false] }],
                        ['bold', 'italic', 'underline'],
                        [{ 'list': 'ordered' }, { 'list': 'bullet' }],
                        ['clean']
                    ]
                }
            });
            updateSyllabusHoursSummary();
        });

        $(document).off('click.srem').on('click.srem', '.remove-subject-btn', function() {
            if ($('.subject-form').length > 1) {
                $(this).closest('.subject-form').remove();
                updateSyllabusHoursSummary();
            }
        });

        // ADD syllabus: submit with Quill sync + form reset
        $(this).on('submit', '#add-syllabus-admin', function(e) {
            e.preventDefault();
            const hoursCheck = updateSyllabusHoursSummary();
            if (!hoursCheck.valid) {
                $('.syllabus-hours-summary').removeClass('d-none');
                $('#syllabus-hours-summary')[0].scrollIntoView({ behavior: 'smooth', block: 'center' });
                return;
            }
            $('#add-syllabus-admin .subject-form').each(function() {
                const edEl = $(this).find('[id^="syl-add-ed"]')[0];
                if (edEl) { const qi = Quill.find(edEl); if (qi) $(this).find('.syl-topic-hidden').val(qi.root.innerHTML); }
            });
            $.ajax({
                url: "{{ route('add-syllabus') }}", method: 'POST', data: $(this).serialize(),
                success: function(r) {
                    $('.show-result-of-syllabus').html(`<div class="alert alert-success fze alert-dismissible fade show"><strong>${r.message}</strong><button type="button" class="btn-close shadow-none" data-bs-dismiss="alert"></button></div>`);
                    $('#add-syllabus-admin')[0].reset();
                    $('#choose-course-duration,#choose-course-yearorsemester,#choose-course-hours').val('');
                    $('#add-syllabus-admin .choose-syllabus-details').empty();
                    $('.choose-syllabus-submit-row').addClass('d-none');
                    $('.syllabus-hours-summary').addClass('d-none');
                    setTimeout(()=>$('.show-result-of-syllabus .alert').alert('close'), 3000);
                },
                error: function(xhr) {
                    let msg='Something went wrong.';
                    if(xhr.responseJSON&&xhr.responseJSON.errors) msg=Object.values(xhr.responseJSON.errors).flat().join('<br>');
                    else if(xhr.responseJSON&&xhr.responseJSON.message) msg=xhr.responseJSON.message;
                    $('.show-result-of-syllabus').html(`<div class="alert alert-danger fze alert-dismissible fade show"><strong>${msg}</strong><button type="button" class="btn-close shadow-none" data-bs-dismiss="alert"></button></div>`);
                }
            });
        });

        // EDIT syllabus: open — fill all fields
        $(document).on('click', '.edit-syllabus-content', function() {
            const btn = $(this);
            const dept=btn.data('department'), course=btn.data('course'), yr=btn.data('year');
            const sem=btn.data('semester'), topic=btn.data('topic')||'';
            const $f = $('#syllabus-edit-form');
            $f.find('#syllabus-id').val(btn.data('id'));
            $f.find('#syllabus-subject').val(btn.data('subject'));
            $f.find('#syllabus-subject-code').val(btn.data('subject-code') || '');
            $f.find('#syllabus-tmmarks').val(btn.data('tmmarks'));
            $f.find('#syllabus-tmhours').val(btn.data('tmhours'));
            $f.find('#syllabus-pmmarks').val(btn.data('pmmarks'));
            $f.find('#syllabus-pmhours').val(btn.data('pmhours'));
            $f.find('#syllabus-department').val(dept);
            fetchSyllabusCourses(dept, $f.find('#syllabus-course'), function(courses) {
                $f.find('#syllabus-course').val(course);
                const matched = (courses||[]).find(c=>c.academic_course_name===course);
                if (matched) {
                    buildYearSemOpts(matched, $f.find('#syllabus-year'), $f.find('#syllabus-semester'));
                    $f.find('#syllabus-year').val(yr);
                    $f.find('#syllabus-semester').val(sem);
                } else {
                    $f.find('#syllabus-year').html(`<option value="${yr}">${yr||'N/A'}</option>`);
                    $f.find('#syllabus-semester').html(`<option value="${sem}">${sem||'N/A'}</option>`);
                }
            }, true);
            $('#edit-syllabus').one('shown.bs.modal', function() {
                setTimeout(()=>{ if(syllabusEditQuill) syllabusEditQuill.root.innerHTML=topic; }, 100);
            });
        });

        // EDIT syllabus: cascade dropdowns inside modal
        $(document).on('change', '#syllabus-department', function() {
            fetchSyllabusCourses($(this).val(), $('#syllabus-course'), function() {
                $('#syllabus-year').html('<option value="">Choose Year</option>');
                $('#syllabus-semester').html('<option value="">Choose Semester</option>');
            }, true);
        });
        $(document).on('change', '#syllabus-course', function() {
            const n=$(this).val(); if(!n) return;
            fetchSyllabusCourseDetails(n, function(v){ buildYearSemOpts(v,$('#syllabus-year'),$('#syllabus-semester')); });
        });

        // EDIT syllabus: submit
        $(document).on('submit', '#syllabus-edit-form', function(e) {
            e.preventDefault();
            if (syllabusEditQuill) $('#syllabus-topic').val(syllabusEditQuill.root.innerHTML);
            // Enable disabled fields so their values are included in serialization
            $('#syllabus-edit-form').find('select:disabled').prop('disabled', false);
            $.ajax({
                url: "{{ route('update-syllabus') }}", method: 'PATCH', data: $(this).serialize(),
                success: function(r) {
                    if (r.status==200) {
                        $('#edit-syllabus').modal('hide');
                        $('.department-choose-for-syllabus-view').trigger('change');
                    }
                },
                error: function(xhr) {
                    let msg='Something went wrong.';
                    if(xhr.responseJSON&&xhr.responseJSON.message) msg=xhr.responseJSON.message;
                    $('.result-syllabus-edit').html(`<div class="alert alert-danger fze alert-dismissible fade show"><strong>${msg}</strong><button type="button" class="btn-close shadow-none" data-bs-dismiss="alert"></button></div>`);
                }
            });
            // Re-disable after submit
            $('#syllabus-edit-form').find('select').prop('disabled', true);
        });

        // DELETE syllabus
        $(document).on('click', '.delete-syllabus-content', function() {
            if (!confirm('Delete this syllabus entry?')) return;
            const id=$(this).data('id'), $row=$(this).closest('tr');
            $.ajax({
                url: "{{ route('delete-syllabus') }}", method: 'DELETE',
                data: { id: id, _token: '{{ csrf_token() }}' },
                success: function(r) {
                    if(r.status==200) {
                        $row.fadeOut(300, function(){ $(this).remove(); });
                        syllabusCache = null; // invalidate cache to force fresh load
                    }
                },
                error: function() { alert('Failed to delete. Please try again.'); }
            });
        });

        // DOWNLOAD syllabus PDF — renders offscreen, downloads as .pdf immediately
        $(document).on('click', '.download-syllabus-pdf', function() {
            const d        = $(this).data();
            const logoUrl  = "{{ asset('assets/images/logo.png') }}";
            const yearSem  = [d.year, d.semester].filter(function(v){ return v && v !== '\u2014' && v !== ''; }).join(' \u00a0|\u00a0 ') || '\u2014';
            const topicHtml = d.topic || '<p style="color:#999;font-style:italic;">No topic content added.</p>';
            const fileName  = 'syllabus-' + (d.subject || 'doc').replace(/[^a-z0-9]/gi, '-').toLowerCase() + '.pdf';
            const btn       = $(this);

            btn.prop('disabled', true).html('<i class="fa-solid fa-spinner fa-spin"></i>');

            // Build an offscreen container
            const $el = $('<div id="syl-pdf-render"></div>').css({
                position:   'fixed',
                top:        '-9999px',
                left:       '-9999px',
                width:      '750px',
                background: '#fff',
                fontFamily: 'Arial, sans-serif',
                color:      '#222',
                padding:    '40px',
                border:     '2px solid #7a0202',
                zIndex:     -1
            });

            $el.html(
                // Header
                '<div style="text-align:center;margin-bottom:14px;">' +
                  '<img src="' + logoUrl + '" style="height:70px;margin-bottom:8px;" crossorigin="anonymous">' +
                  '<div>' +
                    '<h5 style="color:#7a0202;font-weight:800;font-size:18px;text-transform:uppercase;margin:0 0 4px 0;letter-spacing:1px;">GLOBE ALLIED</h5>' +
                    '<p style="background:#f59b29;color:#7a0202;font-weight:800;font-size:14px;padding:4px 18px;border-radius:20px;display:inline-block;margin:0;text-transform:uppercase;letter-spacing:0.5px;">HEALTHCARE SKILL COUNCIL</p>' +
                  '</div>' +
                '</div>' +
                // Title
                '<div style="background:#7a0202;color:#fff;text-align:center;padding:10px 20px;font-size:20px;font-weight:800;letter-spacing:2px;text-transform:uppercase;margin-bottom:6px;">SYLLABUS</div>' +
                '<div style="text-align:center;font-size:12px;color:#7a0202;font-weight:600;text-transform:uppercase;letter-spacing:1px;margin-bottom:20px;">Academic Subject Details</div>' +
                // Info table
                '<table style="width:100%;border-collapse:collapse;margin-bottom:20px;">' +
                  '<tr><td style="padding:6px 10px;font-size:13px;font-weight:700;width:40%;color:#7a0202;">Department</td><td style="padding:6px 2px;font-size:13px;width:4%;">:</td><td style="padding:6px 10px;font-size:13px;">' + d.department + '</td></tr>' +
                  '<tr><td style="padding:6px 10px;font-size:13px;font-weight:700;color:#7a0202;">Course</td><td style="padding:6px 2px;font-size:13px;">:</td><td style="padding:6px 10px;font-size:13px;">' + d.course + '</td></tr>' +
                  '<tr><td style="padding:6px 10px;font-size:13px;font-weight:700;color:#7a0202;">Year / Semester</td><td style="padding:6px 2px;font-size:13px;">:</td><td style="padding:6px 10px;font-size:13px;">' + yearSem + '</td></tr>' +
                  '<tr><td style="padding:6px 10px;font-size:13px;font-weight:700;color:#7a0202;">Subject Name</td><td style="padding:6px 2px;font-size:13px;">:</td><td style="padding:6px 10px;font-size:13px;font-weight:700;">' + d.subject + '</td></tr>' +
                '</table>' +
                // Marks table
                '<table style="width:100%;border-collapse:collapse;margin-bottom:24px;">' +
                  '<thead><tr>' +
                    '<th style="background:#7a0202;color:#fff;font-size:12px;padding:8px 10px;text-align:center;border:1px solid #7a0202;">Theory Max Marks</th>' +
                    '<th style="background:#7a0202;color:#fff;font-size:12px;padding:8px 10px;text-align:center;border:1px solid #7a0202;">Theory Max Hours</th>' +
                    '<th style="background:#7a0202;color:#fff;font-size:12px;padding:8px 10px;text-align:center;border:1px solid #7a0202;">Practical Max Marks</th>' +
                    '<th style="background:#7a0202;color:#fff;font-size:12px;padding:8px 10px;text-align:center;border:1px solid #7a0202;">Practical Max Hours</th>' +
                  '</tr></thead>' +
                  '<tbody><tr>' +
                    '<td style="font-size:13px;padding:8px 10px;text-align:center;border:1px solid #e0c0c0;">' + d.tmmarks + '</td>' +
                    '<td style="font-size:13px;padding:8px 10px;text-align:center;border:1px solid #e0c0c0;">' + d.tmhours + '</td>' +
                    '<td style="font-size:13px;padding:8px 10px;text-align:center;border:1px solid #e0c0c0;">' + d.pmmarks + '</td>' +
                    '<td style="font-size:13px;padding:8px 10px;text-align:center;border:1px solid #e0c0c0;">' + d.pmhours + '</td>' +
                  '</tr></tbody>' +
                '</table>' +
                // Topic section
                '<div style="margin-bottom:30px;">' +
                  '<div style="font-weight:800;font-size:13px;color:#7a0202;text-transform:uppercase;border-bottom:2px solid #7a0202;padding-bottom:5px;margin-bottom:12px;letter-spacing:1px;">Topics / Syllabus Content</div>' +
                  '<div style="font-size:13px;color:#333;line-height:1.8;padding:14px 16px;border:1px solid #f0d0d0;border-radius:4px;background:#fffafa;">' +
                    '<style>.syl-tc p{margin:0 0 8px 0;}.syl-tc ul,.syl-tc ol{margin:0 0 8px 20px;padding:0;}.syl-tc li{margin-bottom:4px;}</style>' +
                    '<div class="syl-tc">' + topicHtml + '</div>' +
                  '</div>' +
                '</div>' +

                // Footer
                '<div style="background:#7a0202;color:#fff;text-align:center;padding:8px;font-size:11px;margin-top:20px;">' +
                  'Globe Allied Healthcare Skill Council &bull; Ground Floor, 4 Debinibas Road, Dumdum, Kolkata-700074<br>' +
                  '<span style="font-weight:600;color:#fbd13a;">Developed &amp; Designed by <a href="https://digityxindiaa.in/" target="_blank" style="color:#fbd13a;font-weight:700;">DIGITYX</a></span>' +
                '</div>'
            );

            $('body').append($el);

            html2canvas($el[0], { scale: 2, useCORS: true, logging: false, backgroundColor: '#fff' }).then(function(canvas) {
                $el.remove();
                btn.prop('disabled', false).html('<i class="fa-solid fa-file-pdf"></i>');

                const imgData = canvas.toDataURL('image/png');
                const { jsPDF } = window.jspdf;
                const pdf = new jsPDF({ orientation: 'portrait', unit: 'mm', format: 'a4' });

                const pageW  = pdf.internal.pageSize.getWidth();
                const pageH  = pdf.internal.pageSize.getHeight();
                const margin = 10;
                const imgW   = pageW - margin * 2;
                const imgH   = (canvas.height * imgW) / canvas.width;

                if (imgH <= pageH - margin * 2) {
                    pdf.addImage(imgData, 'PNG', margin, margin, imgW, imgH);
                } else {
                    // Multi-page: slice canvas into A4-height chunks
                    const ratio    = canvas.width / imgW;
                    const pageHpx  = (pageH - margin * 2) * ratio;
                    let   srcY     = 0;
                    let   first    = true;
                    while (srcY < canvas.height) {
                        if (!first) pdf.addPage();
                        const sliceH = Math.min(pageHpx, canvas.height - srcY);
                        const tmpC   = document.createElement('canvas');
                        tmpC.width   = canvas.width;
                        tmpC.height  = sliceH;
                        tmpC.getContext('2d').drawImage(canvas, 0, srcY, canvas.width, sliceH, 0, 0, canvas.width, sliceH);
                        const sliceData = tmpC.toDataURL('image/png');
                        const sliceHmm  = sliceH / ratio;
                        pdf.addImage(sliceData, 'PNG', margin, margin, imgW, sliceHmm);
                        srcY  += sliceH;
                        first  = false;
                    }
                }

                const pdfBlob = pdf.output('blob');
                const blobUrl = URL.createObjectURL(pdfBlob);
                window.open(blobUrl, '_blank');
                setTimeout(function() { URL.revokeObjectURL(blobUrl); }, 60000);
            }).catch(function() {
                $el.remove();
                btn.prop('disabled', false).html('<i class="fa-solid fa-file-pdf"></i>');
                alert('Failed to generate PDF. Please try again.');
            });
        });

        $(this).on('submit', '#add-institute', function(e) {
            e.preventDefault();
            let form = $(this);
            let btn = form.find('#add-institute-submit-btn');
            btn.prop('disabled', true).html('Submitting...');

            $.ajax({
                url: "{{ route('add-institute') }}",
                method: 'POST',
                data: new FormData(this),
                processData: false,
                contentType: false,
                success: function(response) {
                    $('.result-institute-add').html(`
                            <div class="alert alert-success fze alert-dismissible fade show" role="alert">
                                <strong>${response.message || 'Institute added successfully!'}</strong>
                                <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        `);
                    form.trigger('reset');
                    btn.prop('disabled', false).html('Submit');

                    // Refresh the auto-generated institute code so the next
                    // submission gets a new code instead of the stale one.
                    if (response.next_institute_code) {
                        $('#institute-code').val(response.next_institute_code);
                    }

                    // Append new row to table without page reload
                    if (response.institute) {
                        let inst = response.institute;
                        let logoHtml = inst.institute_logo
                            ? '<img src="/storage/' + inst.institute_logo + '" alt="logo" width="50" height="50" class="rounded" style="object-fit:cover; border:1px solid #dee2e6;">'
                            : '<span class="fze main-font text-muted small">No Logo</span>';
                        let newStatus = inst.institute_status || 'active';
                        let statusBadge = newStatus === 'active'
                            ? '<span class="badge bg-success fze text-capitalize status-badge">active</span>'
                            : '<span class="badge bg-danger fze text-capitalize status-badge">inactive</span>';
                        let statusBtnClass = newStatus === 'active' ? 'btn-warning' : 'btn-success';
                        let statusBtnIcon = newStatus === 'active' ? 'fa-toggle-on' : 'fa-toggle-off';
                        let yearsBadge = inst.institute_years
                            ? '<span class="badge bg-info text-white fze">' + inst.institute_years + ' Yr</span>'
                            : '<span class="fze main-font text-muted">—</span>';

                        // For old (legacy) institutes, show the latest affiliation code
                        // and expiry date instead of the original center code.
                        let legacy = inst.legacy_affiliation || null;
                        let displayCode = legacy ? (legacy.latest_center_code || inst.institute_code) : inst.institute_code;
                        let displayExpiry = legacy ? (legacy.expiry_date || inst.institute_end_date) : inst.institute_end_date;

                        let rowCount = $('.institute-table tbody tr').length;
                        let newRow = `
                            <tr data-institute-id="${inst.id}">
                                <th scope="row" class="text-center fze main-font">${rowCount}</th>
                                <td class="text-center">${logoHtml}</td>
                                <td class="fze main-font text-capitalize">${inst.institute_name}</td>
                                <td class="fze main-font text-uppercase">${displayCode}</td>
                                <td class="fze main-font">${inst.institute_email}</td>
                                <td class="fze main-font">${inst.institute_phone || '—'}</td>
                                <td class="fze main-font text-capitalize">${inst.institute_date}</td>
                                <td class="fze main-font text-capitalize">${displayExpiry || '—'}</td>
                                <td class="fze main-font text-center">${yearsBadge}</td>
                                <td class="text-center">${statusBadge}</td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-primary fze edit-institute-btn" data-id="${inst.id}" title="Edit">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </button>
                                    <button class="btn btn-sm ${statusBtnClass} fze toggle-institute-status-btn" data-id="${inst.id}" title="${newStatus === 'active' ? 'Deactivate' : 'Activate'}">
                                        <i class="fa-solid ${statusBtnIcon}"></i>
                                    </button>
                                </td>
                            </tr>`;

                        // Remove "No institutes found" row if present
                        let emptyRow = $('.institute-table tbody tr td[colspan="11"]');
                        if (emptyRow.length) emptyRow.closest('tr').remove();

                        $('.institute-table tbody').append(newRow);
                    }

                    setTimeout(() => { $('.result-institute-add .alert').alert('close'); }, 3000);
                },
                error: function(xhr) {
                    btn.prop('disabled', false).html('Submit');
                    let message = 'Something went wrong. Please try again.';
                    if (xhr.status === 422) {
                        const errors = xhr.responseJSON.errors;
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

                    $('.result-institute-add').html(`
                            <div class="alert alert-danger fze alert-dismissible fade show" role="alert">
                                ${message}
                                <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        `);
                }
            });
        });

        // ===== INSTITUTE: AUTO CALCULATE END DATE =====
        function calculateEndDate(startDateId, yearsId, endDateId) {
            let startDate = $('#' + startDateId).val();
            let years = parseInt($('#' + yearsId).val());

            if (startDate && years) {
                let parts = startDate.split('/');
                let start;
                if (parts.length === 3) {
                    start = new Date(parts[2], parts[1] - 1, parts[0]);
                } else {
                    start = new Date(startDate);
                }
                if (!isNaN(start.getTime())) {
                    start.setFullYear(start.getFullYear() + years);
                    start.setDate(start.getDate() - 1);
                    let day = ("0" + start.getDate()).slice(-2);
                    let month = ("0" + (start.getMonth() + 1)).slice(-2);
                    let year = start.getFullYear();
                    // Keep dd/mm/yyyy — matches the start-date format so the backend
                    // (strtotime with / → - swap) parses it consistently.
                    $('#' + endDateId).val(day + '/' + month + '/' + year);
                    return;
                }
                $('#' + endDateId).val('');
            } else {
                $('#' + endDateId).val('');
            }
        }

        $('#institute-date, #institute-years').on('change', function() {
            calculateEndDate('institute-date', 'institute-years', 'institute-end-date');
        });

        $('#edit-institute-date, #edit-institute-years').on('change', function() {
            calculateEndDate('edit-institute-date', 'edit-institute-years', 'edit-institute-end-date');
        });

        // ===== INSTITUTE: EDIT BUTTON =====
        $(document).on('click', '.edit-institute-btn', function() {
            let id = $(this).data('id');
            $.get("{{ route('get-institute', '') }}/" + id, function(response) {
                if (response.status === 200) {
                    let inst = response.institute;
                    // For old (legacy) institutes, use the latest legacy affiliation
                    // data instead of the original centre code / dates — same logic
                    // as the View Institutes table.
                    let legacy = inst.legacy_affiliation || null;
                    let displayCode  = legacy ? (legacy.latest_center_code || inst.institute_code) : inst.institute_code;
                    let displayStart = legacy ? (legacy.affiliation_date || inst.institute_date) : inst.institute_date;
                    let displayExpiry = legacy ? (legacy.expiry_date || inst.institute_end_date) : inst.institute_end_date;

                    $('#edit-institute-id').val(inst.id);
                    $('#edit-institute-name').val(inst.institute_name);
                    $('#edit-institute-code').val(displayCode);
                    $('#edit-institute-email').val(inst.institute_email);
                    $('#edit-institute-phone').val(inst.institute_phone || '');
                    $('#edit-institute-address').val(inst.institute_address || '');
                    var editDate = (displayStart || '');
                    if (editDate) {
                        var d = new Date(editDate);
                        if (!isNaN(d.getTime())) {
                            var day = ('0' + d.getDate()).slice(-2);
                            var month = ('0' + (d.getMonth() + 1)).slice(-2);
                            var year = d.getFullYear();
                            editDate = day + '/' + month + '/' + year;
                        }
                    }
                    $('#edit-institute-date').val(editDate);
                    $('#edit-institute-years').val(inst.institute_years || '');
                    $('#edit-center-fee-type').val(inst.center_fee_type || '');
                    // Fee-tier allotment options were trimmed to Old Fee 1-3 (they come from
                    // the Academic Old / 22-26 center fee menus). Legacy consultant/new-fee
                    // allotments deliberately show as "-- None --" instead of a blank select.
                    $('#edit-old-fee-type').val(['old_fee1', 'old_fee2', 'old_fee3'].indexOf(inst.old_center_fee_type) !== -1 ? inst.old_center_fee_type : '');
                    $('#edit-226-fee-type').val(['old_fee1', 'old_fee2', 'old_fee3'].indexOf(inst.fee_226_type) !== -1 ? inst.fee_226_type : '');
                    $('#edit-head-name').val(inst.head_name || '');
                    $('#edit-head-position').val(inst.head_position || '');

                    // Pre-check affiliation checkboxes from saved selections
                    $('.edit-aff-check').prop('checked', false);
                    if (inst.affiliation_selections) {
                        Object.keys(inst.affiliation_selections).forEach(function (field) {
                            (inst.affiliation_selections[field] || []).forEach(function (val) {
                                $('.edit-aff-check[data-field="' + field + '"][data-value="' + val + '"]').prop('checked', true);
                            });
                        });
                    }

                    if (inst.head_aadhaar) {
                        var aadhaarPath = inst.head_aadhaar.indexOf('institute_head_docs/') === -1 ? 'institute_head_docs/' + inst.head_aadhaar : inst.head_aadhaar;
                        $('#edit-current-head-aadhaar-link').attr('href', '/storage/' + aadhaarPath).show();
                        $('#edit-no-head-aadhaar').hide();
                    } else {
                        $('#edit-current-head-aadhaar-link').hide();
                        $('#edit-no-head-aadhaar').show();
                    }
                    if (inst.head_pan) {
                        var panPath = inst.head_pan.indexOf('institute_head_docs/') === -1 ? 'institute_head_docs/' + inst.head_pan : inst.head_pan;
                        $('#edit-current-head-pan-link').attr('href', '/storage/' + panPath).show();
                        $('#edit-no-head-pan').hide();
                    } else {
                        $('#edit-current-head-pan-link').hide();
                        $('#edit-no-head-pan').show();
                    }

                    if (inst.head_document) {
                        var docPath = inst.head_document.indexOf('institute_head_docs/') === -1 ? 'institute_head_docs/' + inst.head_document : inst.head_document;
                        $('#edit-current-head-doc-link').attr('href', '/storage/' + docPath).show();
                        $('#edit-no-head-doc').hide();
                    } else {
                        $('#edit-current-head-doc-link').hide();
                        $('#edit-no-head-doc').show();
                    }
                    if (inst.head_pic) {
                        var picPath = inst.head_pic.indexOf('institute_head_pics/') === -1 ? 'institute_head_pics/' + inst.head_pic : inst.head_pic;
                        $('#edit-current-head-pic').attr('src', '/storage/' + picPath).show();
                        $('#edit-no-head-pic').hide();
                    } else {
                        $('#edit-current-head-pic').hide();
                        $('#edit-no-head-pic').show();
                    }

                    if (inst.institute_logo) {
                        var logoPath = inst.institute_logo.indexOf('institute_logos/') === -1 ? 'institute_logos/' + inst.institute_logo : inst.institute_logo;
                        $('#edit-current-logo').attr('src', '/storage/' + logoPath).show();
                        $('#edit-no-logo').hide();
                    } else {
                        $('#edit-current-logo').hide();
                        $('#edit-no-logo').show();
                    }

                    calculateEndDate('edit-institute-date', 'edit-institute-years', 'edit-institute-end-date');
                    // Legacy/imported institutes may have no "years" set — show their
                    // existing end date so it stays visible and is preserved on update.
                    // Use the legacy expiry when available (already resolved above).
                    // Parse the Y-m-d portion directly (timezone-safe, no day-off-by-one).
                    if (!inst.institute_years && displayExpiry) {
                        var edStr = String(displayExpiry).substring(0, 10).split('-');
                        if (edStr.length === 3) {
                            $('#edit-institute-end-date').val(edStr[2] + '/' + edStr[1] + '/' + edStr[0]);
                        }
                    }
                    new bootstrap.Modal(document.getElementById('editInstituteModal')).show();
                }
            }).fail(function() {
                alert('Failed to load institute data.');
            });
        });

        // ===== INSTITUTE: AUTO-GENERATE PASSWORD =====
        $(document).on('click', '#auto-generate-password-btn', function() {
            let chars = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghjkmnpqrstuvwxyz23456789';
            let password = '';
            for (let i = 0; i < 8; i++) {
                password += chars[Math.floor(Math.random() * chars.length)];
            }
            $('#edit-password').val(password);
            $('#edit-password-confirm').val(password);
        });

        $(document).on('click', '#add-auto-generate-password-btn', function() {
            let chars = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghjkmnpqrstuvwxyz23456789';
            let password = '';
            for (let i = 0; i < 8; i++) {
                password += chars[Math.floor(Math.random() * chars.length)];
            }
            $('#institute-password').val(password);
        });

        // ===== INSTITUTE: PASSWORD SHOW/HIDE TOGGLE =====
        $(document).on('click', '.toggle-password-btn', function() {
            let targetId = $(this).data('target');
            let input = $('#' + targetId);
            let icon = $(this).find('i');
            if (input.attr('type') === 'password') {
                input.attr('type', 'text');
                icon.removeClass('fa-eye').addClass('fa-eye-slash');
            } else {
                input.attr('type', 'password');
                icon.removeClass('fa-eye-slash').addClass('fa-eye');
            }
        });

        // ===== INSTITUTE: UPDATE FORM SUBMIT =====
        $(document).on('submit', '#update-institute-form', function(e) {
            e.preventDefault();
            let form = $(this);
            let btn = form.find('#update-institute-submit-btn');
            btn.prop('disabled', true).html('Updating...');

            $.ajax({
                url: "{{ route('update-institute') }}",
                method: 'POST',
                data: new FormData(this),
                processData: false,
                contentType: false,
                success: function(response) {
                    let instId = $('#edit-institute-id').val();

                    // Reload the saved record and re-render the row from the server so it
                    // matches the server-rendered table exactly (the view table has a
                    // center-fee column, so form values can't be written by fixed indexes).
                    $.get("{{ route('get-institute', '') }}/" + instId, function(res) {
                        if (res.status !== 200) return;
                        let inst = res.institute;
                        let row = $('tr[data-institute-id="' + instId + '"]');
                        if (!row.length) return;

                        let logoHtml = inst.institute_logo
                            ? '<img src="/storage/' + inst.institute_logo + '" alt="logo" width="42" height="42" class="rounded-circle" style="object-fit:cover; border:2px solid #ffcbc8;">'
                            : '<span class="fze main-font text-muted small">No Logo</span>';
                        let feeLabel = inst.center_fee_type === 'center1' ? 'Fee 1'
                            : inst.center_fee_type === 'center2' ? 'Fee 2'
                            : inst.center_fee_type === 'center3' ? 'Fee 3' : '—';
                        let feeHtml = '<span class="badge rounded-pill ' + (feeLabel !== '—' ? 'bg-info text-white' : 'bg-secondary') + ' fze px-3 py-1">' + feeLabel + '</span>';
                        let yearsHtml = inst.institute_years
                            ? '<span class="badge rounded-pill bg-info text-white fze px-3 py-1">' + inst.institute_years + ' Yr</span>'
                            : '<span class="fze main-font text-muted">—</span>';
                        let statusHtml = (inst.institute_status || 'active') === 'active'
                            ? '<span class="badge rounded-pill bg-success fze text-capitalize status-badge px-3 py-1">active</span>'
                            : '<span class="badge rounded-pill bg-danger fze text-capitalize status-badge px-3 py-1">inactive</span>';
                        let fmtDate = function(v) {
                            if (!v) return '—';
                            let s = String(v).substring(0, 10).split('-');
                            return s.length === 3 ? s[2] + '/' + s[1] + '/' + s[0] : '—';
                        };

                        // NOTE: find('td') excludes the leading <th> (Sr. No.), so
                        // eq(0)=logo, eq(1)=name, eq(2)=fee, eq(3)=start, eq(4)=end,
                        // eq(5)=years, eq(6)=head name, eq(7)=status.
                        row.find('td').eq(0).html(logoHtml);
                        row.find('td').eq(1).html(`<span class="fze main-font text-capitalize fw-semibold">${inst.institute_name}</span>`);
                        row.find('td').eq(2).html(feeHtml);
                        row.find('td').eq(3).html(`<span class="fze main-font text-center">${fmtDate(inst.institute_date)}</span>`);
                        row.find('td').eq(4).html(`<span class="fze main-font text-center">${fmtDate(inst.institute_end_date)}</span>`);
                        row.find('td').eq(5).html(`<span class="fze main-font text-center">${yearsHtml}</span>`);
                        row.find('td').eq(6).html(`<span class="fze main-font text-capitalize text-center">${inst.head_name || '—'}</span>`);
                        row.find('td').eq(7).html(statusHtml);

                        // Keep the View button's data attributes in sync too
                        row.find('.view-institute-btn')
                            .attr('data-start', inst.institute_date || '')
                            .attr('data-end', inst.institute_end_date || '—')
                            .attr('data-years', inst.institute_years || '—')
                            .attr('data-fee', feeLabel)
                            .attr('data-head-name', inst.head_name || '—')
                            .attr('data-head-position', inst.head_position || '—');
                    }).fail(function() {
                        // Data is already saved server-side; leave the row as-is.
                    });

                    // Show success and close modal
                    $('.result-institute-edit').html(`
                            <div class="alert alert-success fze alert-dismissible fade show" role="alert">
                                <strong>${response.message || 'Institute updated successfully!'}</strong>
                                <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        `);
                    btn.prop('disabled', false).html('Update Institute');

                    // Close modal after short delay
                    setTimeout(() => {
                        $('#editInstituteModal').modal('hide');
                        form[0].reset();
                        $('#edit-password').val('');
                        $('#edit-password-confirm').val('');
                    }, 800);

                    setTimeout(() => { $('.result-institute-edit .alert').alert('close'); }, 3000);
                },
                error: function(xhr) {
                    btn.prop('disabled', false).html('Update Institute');
                    let message = 'Something went wrong. Please try again.';
                    if (xhr.status === 422) {
                        const errors = xhr.responseJSON.errors;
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
                    $('.result-institute-edit').html(`
                            <div class="alert alert-danger fze alert-dismissible fade show" role="alert">
                                ${message}
                                <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        `);
                }
            });
        });

        // ===== INSTITUTE: TOGGLE STATUS =====
        $(document).on('click', '.toggle-institute-status-btn', function() {
            let btn = $(this);
            let id = btn.data('id');
            let row = btn.closest('tr');
            let currentStatus = btn.hasClass('btn-warning') ? 'active' : 'inactive';
            let action = currentStatus === 'active' ? 'deactivate' : 'activate';

            if (!confirm('Are you sure you want to ' + action + ' this institute?')) return;

            $.post("{{ route('toggle-institute-status') }}", {
                _token: "{{ csrf_token() }}",
                'institute-id': id
            }, function(response) {
                let newStatus = response.institute_status;
                if (newStatus === 'inactive') {
                    btn.removeClass('btn-warning').addClass('btn-success');
                    btn.html('<i class="fa-solid fa-toggle-off"></i>');
                    btn.attr('title', 'Activate');
                    row.find('.status-badge').removeClass('bg-success').addClass('bg-danger').text('inactive');
                } else {
                    btn.removeClass('btn-success').addClass('btn-warning');
                    btn.html('<i class="fa-solid fa-toggle-on"></i>');
                    btn.attr('title', 'Deactivate');
                    row.find('.status-badge').removeClass('bg-danger').addClass('bg-success').text('active');
                }
            }).fail(function() {
                alert('Failed to update status.');
            });
        });

        // institute-table initialized lazily

        function loadCoursesForPage(department, page, search) {
            if (!department) {
                $('#view-courses-table').html('<tr><td colspan="10" class="text-capitalize main-font fze">please choose the department first</td></tr>');
                $('.course-pagination-wrapper').empty();
                return;
            }
            search = search || '';
            $.ajax({
                url: "{{ route('fetchcourse-by-department') }}",
                method: 'POST',
                data: {
                    department: department,
                    page: page,
                    search: search,
                    _token: "{{ csrf_token() }}"
                },
                success: function(response) {
                    if (response.status == 200) {
                        const startFrom = ((response.current_page - 1) * response.per_page) + 1;
                        let rows = '';
                        $.each(response.data, function(index, value) {
                            rows += `
                                <tr>
                                    <th scope="row" class="text-capitalize main-font fze text-start">${startFrom + index}</th>
                                    <td class="text-capitalize main-font fze">${value.academic_course_name}</td>
                                    <td class="text-capitalize main-font fze">${value.academic_course_short_name}</td>
                                    <td class="text-capitalize main-font fze">${value.choose_eligibility}</td>
                                    <td class="text-capitalize main-font fze">${value.choose_duration}</td>
                                    <td class="text-capitalize main-font fze">${value.course_hours || '—'}</td>
                                    <td class="text-capitalize main-font fze">${value.choose_sem_or_year}</td>
                                    <td class="text-capitalize main-font fze">${value.choose_sem_or_year_count}</td>
                                    <td class="text-capitalize main-font fze">${value.academic_total_fees}</td>
                                    <td class="text-capitalize main-font fze">
                                        <button type="button" class="btn btn-primary shadow-none border-0 fze update-academic-course" data-bs-toggle="modal" data-bs-target="#edit-academic-course-modal"
                                            data-id="${value.id}"
                                            data-department="${value.choose_course}"
                                            data-coursename="${value.academic_course_name}"
                                            data-shortname="${value.academic_course_short_name}"
                                            data-eligibility="${value.choose_eligibility}"
                                            data-duration="${value.choose_duration}"
                                            data-coursehours="${value.course_hours || ''}"
                                            data-semoryear="${value.choose_sem_or_year}"
                                            data-semyearcount="${value.choose_sem_or_year_count}"
                                            data-admissionfee="${value.academic_admission_fees}"
                                            data-registrationfee="${value.academic_registration_fees}"
                                            data-semyearlyfee="${value.academic_semoryearly_fees}"    data-totalfee="${value.academic_total_fees}"
    data-programme-overview="${encodeURIComponent(value.programme_overview || '')}"
    data-programme-objectives="${encodeURIComponent(value.programme_objectives || '')}"
    data-learning-outcomes="${encodeURIComponent(value.learning_outcomes || '')}"
    data-career-opportunities="${encodeURIComponent(value.career_opportunities || '')}"
    data-employment-sectors="${encodeURIComponent(value.employment_sectors || '')}"
><i class="fa-solid fa-pen-to-square"></i></button>
                                        <button type="button" class="btn btn-danger shadow-none border-0 fze delete-academic-course" data-id="${value.id}"><i class="fa-solid fa-trash"></i></button>
                                    </td>
                                </tr>
                            `;
                        });
                        $('#view-courses-table').html(rows);

                        // Render pagination controls
                        let paginationHtml = '<nav class="mt-3"><ul class="pagination pagination-sm justify-content-center mb-0">';
                        const current = response.current_page;
                        const last = response.last_page;
                        paginationHtml += `<li class="page-item ${current <= 1 ? 'disabled' : ''}"><a class="page-link course-page-link shadow-none fze" href="#" data-page="${current - 1}">Previous</a></li>`;
                        for (let p = 1; p <= last; p++) {
                            paginationHtml += `<li class="page-item ${p === current ? 'active' : ''}"><a class="page-link course-page-link shadow-none fze" href="#" data-page="${p}">${p}</a></li>`;
                        }
                        paginationHtml += `<li class="page-item ${current >= last ? 'disabled' : ''}"><a class="page-link course-page-link shadow-none fze" href="#" data-page="${current + 1}">Next</a></li>`;
                        paginationHtml += '</ul></nav>';
                        paginationHtml += `<p class="text-center fze text-muted mb-0 mt-1">Showing ${response.from || startFrom} to ${Math.min(startFrom + response.data.length - 1, response.total)} of ${response.total} courses</p>`;
                        $('.course-pagination-wrapper').html(paginationHtml);
                    } else {
                        const noResultsMsg = search
                            ? 'No courses match your search for &ldquo;' + $('<div>').text(search).html() + '&rdquo;.'
                            : 'No courses available for this department.';
                        $('#view-courses-table').html('<tr><td colspan="10" class="text-capitalize main-font fze text-center">' + noResultsMsg + '</td></tr>');
                        $('.course-pagination-wrapper').empty();
                    }
                },
                error: function(xhr) {
                    let errorMessage = 'An error occurred';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMessage = xhr.responseJSON.message;
                    }
                    $('#view-courses-table').html('<tr><td colspan="10" class="text-center fze">' + errorMessage + '</td></tr>');
                    $('.course-pagination-wrapper').empty();
                }
            });
        }

        // Handle department change for course listing
        let lastSelectedDept = '';
        $(document).on('change', '.department-choose-for-course-view', function() {
            lastSelectedDept = $(this).val();
            currentCoursePage = 1;
            loadCoursesForPage(lastSelectedDept, 1, $('.course-search-input').val());
        });

        // Handle live search for course listing (debounced)
        let courseSearchTimer;
        $(document).on('keyup', '.course-search-input', function() {
            clearTimeout(courseSearchTimer);
            const $this = $(this);
            courseSearchTimer = setTimeout(function() {
                if (lastSelectedDept) {
                    currentCoursePage = 1;
                    loadCoursesForPage(lastSelectedDept, 1, $this.val());
                }
            }, 400);
        });

        // Handle pagination link clicks
        $(document).on('click', '.course-page-link', function(e) {
            e.preventDefault();
            const page = $(this).data('page');
            if (page && lastSelectedDept) {
                currentCoursePage = page;
                loadCoursesForPage(lastSelectedDept, page, $('.course-search-input').val());
            }
        });

        // ─── View Syllabus: department + course filter ───────────────────────
        var syllabusCache = null;

        // Client-side pagination state for the view-syllabus table (10 rows/page)
        var SYLLABUS_PAGE_SIZE = 10;
        var syllabusRows = [];       // current filtered result set
        var syllabusPage = 1;        // current page (1-based)

        // Render only the current page's slice (SYLLABUS_PAGE_SIZE rows) into the
        // table body, with continuous serial numbers across pages.
        function renderSyllabusPageRows() {
            const total = syllabusRows.length;
            const totalPages = Math.max(1, Math.ceil(total / SYLLABUS_PAGE_SIZE));
            if (syllabusPage > totalPages) syllabusPage = totalPages;
            if (syllabusPage < 1) syllabusPage = 1;

            const start = (syllabusPage - 1) * SYLLABUS_PAGE_SIZE;
            const pageRows = syllabusRows.slice(start, start + SYLLABUS_PAGE_SIZE);

            const $tbody = $('#view-syllabus-table');
            $tbody.empty();
            $.each(pageRows, function(idx, s) {
                const serial = start + idx + 1; // continuous numbering across pages
                const safeT = s.topic ? s.topic.replace(/"/g, '&quot;') : '';
                const subCode = s.subject_code || '—';
                $tbody.append(`                                    <tr>
                                        <th scope="row" class="text-capitalize main-font fze text-start">${serial}</th>
                                        <td class="text-capitalize main-font fze">${s.department}</td>
                                        <td class="text-capitalize main-font fze">${s.course}</td>
                                        <td class="text-capitalize main-font fze text-center">${subCode}</td>
                                        <td class="text-capitalize main-font fze">${s.subject_name}</td>
                                        <td class="text-capitalize main-font fze">
                                            <button class="btn btn-primary shadow-none border-0 fze edit-syllabus-content me-1"
                                                data-bs-toggle="modal" data-bs-target="#edit-syllabus"
                                                data-id="${s.id}" data-department="${s.department}"
                                                data-course="${s.course}" data-year="${s.year||''}"
                                                data-semester="${s.semester||''}" data-subject="${s.subject_name}"
                                                data-subject-code="${subCode}"
                                                data-tmmarks="${s.theory_max_marks}" data-tmhours="${s.theory_max_hours}"
                                                data-pmmarks="${s.practical_max_marks}" data-pmhours="${s.practical_max_hours}"
                                                data-topic="${safeT}">
                                                <i class="fa-solid fa-pen-to-square"></i></button>
                                            <button class="btn btn-danger shadow-none border-0 fze delete-syllabus-content me-1"
                                                data-id="${s.id}">
                                                <i class="fa-solid fa-trash"></i></button>
                                            <button class="btn btn-secondary shadow-none border-0 fze download-syllabus-pdf"
                                                data-id="${s.id}" data-subject="${s.subject_name}"
                                                data-course="${s.course}" data-department="${s.department}"
                                                data-year="${s.year||''}" data-semester="${s.semester||''}"
                                                data-tmmarks="${s.theory_max_marks}" data-tmhours="${s.theory_max_hours}"
                                                data-pmmarks="${s.practical_max_marks}" data-pmhours="${s.practical_max_hours}"
                                                data-topic="${safeT}">
                                                <i class="fa-solid fa-file-pdf"></i></button>
                                        </td>
                                    </tr>`);
            });

            renderSyllabusPagination(totalPages, start, pageRows.length, total);
        }

        // Build the pagination bar: "Showing X–Y of N" + « prev, windowed page
        // numbers, next ». No-op if the container is missing.
        function renderSyllabusPagination(totalPages, start, shown, total) {
            const $bar = $('#syllabus-pagination');
            if (!$bar.length) return;
            if (total === 0) { $bar.empty(); return; }

            let html = '<span class="fze main-font me-3">Showing ' + (start + 1) + '–' + (start + shown) + ' of ' + total + '</span>';
            html += '<ul class="pagination pagination-sm mb-0">';
            html += '<li class="page-item ' + (syllabusPage === 1 ? 'disabled' : '') + '">'
                  + '<a href="javascript:void(0)" class="page-link syllabus-page-link" data-page="' + (syllabusPage - 1) + '">&laquo;</a></li>';

            let from = Math.max(1, syllabusPage - 3);
            let to = Math.min(totalPages, from + 6);
            from = Math.max(1, to - 6);
            for (let p = from; p <= to; p++) {
                html += '<li class="page-item ' + (p === syllabusPage ? 'active' : '') + '">'
                      + '<a href="javascript:void(0)" class="page-link syllabus-page-link" data-page="' + p + '">' + p + '</a></li>';
            }

            html += '<li class="page-item ' + (syllabusPage === totalPages ? 'disabled' : '') + '">'
                  + '<a href="javascript:void(0)" class="page-link syllabus-page-link" data-page="' + (syllabusPage + 1) + '">&raquo;</a></li>';
            html += '</ul>';
            $bar.html(html);
        }

        // Page navigation (delegated — the bar is re-rendered on every page change)
        $(document).on('click', '.syllabus-page-link', function() {
            const p = parseInt($(this).data('page'), 10);
            const totalPages = Math.max(1, Math.ceil(syllabusRows.length / SYLLABUS_PAGE_SIZE));
            if (isNaN(p) || p < 1 || p > totalPages || p === syllabusPage) return;
            syllabusPage = p;
            renderSyllabusPageRows();
        });

        function FetchSyllabuses() {
            // Load courses when department changes
            $(document).on('change', '.department-choose-for-syllabus-view', function() {
                const dept = $(this).val();
                const $courseSelect = $('#syllabus-course-filter');
                if (!dept) {
                    $courseSelect.html('<option value="">Select Department First</option>').prop('disabled', true);
                    $('#view-syllabus-table').html('<tr><td colspan="6" class="text-capitalize main-font fze">please choose the department first</td></tr>');
                    $('#syllabus-pagination').empty();
                    $('#syllabus-download-all-btn').hide().prop('disabled', true);
                    $('.show-result-view-admin-syllabus').empty();
                    syllabusCache = null;
                    return;
                }
                $courseSelect.html('<option value="">Loading courses...</option>').prop('disabled', true);
                // Fetch available courses from the syllabus data or from API
                $.ajax({
                    url: "{{ route('fetch-syllabus-by-department') }}",
                    method: 'POST',
                    data: { department: dept, _token: '{{ csrf_token() }}' },
                    success: function(r) {
                        let courses = [];
                        if (r.status == 200) {
                            courses = [...new Set(r.data.map(function(s) { return s.course; }))];
                            syllabusCache = r.data;
                        } else {
                            // Department has no syllabuses — clear any stale cache so the
                            // previous department's rows are never rendered.
                            syllabusCache = [];
                        }
                        let opts = '<option value="">-- All Courses --</option>';
                        courses.sort().forEach(function(c) {
                            opts += '<option value="' + c.replace(/'/g, '\\\'') + '">' + c + '</option>';
                        });
                        if (courses.length === 0) {
                            opts = '<option value="">No courses found</option>';
                        }
                        $courseSelect.html(opts).prop('disabled', false);
                        // Render table using cached data, avoiding a second AJAX call
                        loadSyllabusTable(dept, '', syllabusCache);
                    },
                    error: function() {
                        $courseSelect.html('<option value="">Failed to load courses</option>').prop('disabled', false);
                        syllabusCache = [];
                        $('#view-syllabus-table').html('<tr><td colspan="6" class="text-capitalize main-font fze text-danger">Failed to load syllabuses.</td></tr>');
                        $('#syllabus-pagination').empty();
                        $('#syllabus-download-all-btn').hide().prop('disabled', true);
                    }
                });
            });

            // Load syllabus when course changes (use cached data)
            $(document).on('change', '#syllabus-course-filter', function() {
                const dept = $('.department-choose-for-syllabus-view').val();
                const course = $(this).val();
                if (syllabusCache) {
                    loadSyllabusTable(dept, course, syllabusCache);
                } else {
                    loadSyllabusTable(dept, course);
                }
            });

            function loadSyllabusTable(dept, course, cachedData) {
                if (!dept) {
                    $('#view-syllabus-table').html('<tr><td colspan="6" class="text-capitalize main-font fze">please choose the department first</td></tr>');
                    $('#syllabus-pagination').empty();
                    $('#syllabus-download-all-btn').hide().prop('disabled', true);
                    return;
                }

                function renderTable(data) {
                    let filteredData = data || [];
                    if (course) {
                        filteredData = (data || []).filter(function(s) { return s.course === course; });
                    }

                    // Store the full result set and always (re)start at the first
                    // page so pagination shows 10 rows per page from the top.
                    syllabusRows = filteredData;
                    syllabusPage = 1;

                    if (filteredData.length === 0) {
                        $('#view-syllabus-table').html('<tr><td colspan="6" class="text-capitalize main-font fze text-center">No syllabuses found.</td></tr>');
                        $('#syllabus-pagination').empty();
                        $('#syllabus-download-all-btn').hide().prop('disabled', true);
                        $('.show-result-view-admin-syllabus').empty();
                        return;
                    }

                    renderSyllabusPageRows();

                    // Show download all button only when a course is selected
                    if (course) {
                        $('#syllabus-download-all-btn').show().prop('disabled', false);
                    } else {
                        $('#syllabus-download-all-btn').hide().prop('disabled', true);
                    }

                    // Hours-vs-course-duration note (only meaningful when a course is selected)
                    if (course && filteredData.length > 0) {
                        checkSyllabusCourseHours(course);
                    } else {
                        $('.show-result-view-admin-syllabus').empty();
                    }
                }

            // Use cached data if available, otherwise fetch via AJAX
                if (cachedData) {
                    renderTable(cachedData);
                } else {
                    $.ajax({
                        url: "{{ route('fetch-syllabus-by-department') }}",
                        method: 'POST',
                        data: { department: dept, course: course, _token: '{{ csrf_token() }}' },
                        success: function(r) {
                            if (r.status == 200) {
                                renderTable(r.data);
                            } else {
                                $('#view-syllabus-table').html('<tr><td colspan="6" class="text-capitalize main-font fze">' + r.message + '</td></tr>');
                                $('#syllabus-pagination').empty();
                                $('#syllabus-download-all-btn').hide().prop('disabled', true);
                            }
                        },
                        error: function() {
                            $('#view-syllabus-table').html('<tr><td colspan="6" class="text-capitalize main-font fze text-danger">Failed to load syllabuses.</td></tr>');
                            $('#syllabus-pagination').empty();
                            $('#syllabus-download-all-btn').hide().prop('disabled', true);
                        }
                    });
                }
            }
        }

        FetchSyllabuses();

        // ─── Syllabus hours check vs course duration hours ────────────────────
        // Shows a note above the table when the total of all subject hours
        // (theory + practical) does not match the course duration hours, with an
        // "Edit Hours" button that opens a manual editor for each subject's hours.
        var syllabusCourseHours = null; // course duration hours of the selected course

        function checkSyllabusCourseHours(course) {
            const $result = $('.show-result-view-admin-syllabus');
            if (!course) { $result.empty(); return; }
            $.ajax({
                url: "{{ route('syllabus-check-hours') }}",
                method: 'POST',
                data: { course: course, _token: '{{ csrf_token() }}' },
                success: function(r) {
                    if (!r || r.status !== 200) { $result.empty(); return; }
                    syllabusCourseHours = r.course_hours;
                    if (r.course_hours === null) {
                        $result.html('<div class="alert alert-warning fze py-2 mb-2"><i class="bi bi-exclamation-triangle me-2"></i>Course duration hours are not set for this course.</div>');
                        return;
                    }
                    if (r.match) {
                        $result.html('<div class="alert alert-success fze py-2 mb-2"><i class="bi bi-check-circle me-2"></i>Total subject hours (' + r.total_hours + ' hrs) match the course duration (' + r.course_hours + ' hrs).</div>');
                        return;
                    }
                    if (r.can_fix) {
                        $result.html('<div class="alert alert-warning fze py-2 mb-2 d-flex align-items-center justify-content-between flex-wrap gap-2">' +
                            '<span><i class="bi bi-exclamation-triangle me-2"></i>Total subject hours (' + r.total_hours + ' hrs) do not match the course duration (' + r.course_hours + ' hrs). Click "Edit Hours" to set each subject\u2019s hours manually.</span>' +
                            '<button type="button" class="btn btn-sm shadow-none fze edit-syllabus-hours-btn" style="background-color:#7a0202;color:#fff;">Edit Hours</button>' +
                        '</div>');
                        return;
                    }
                    $result.empty();
                },
                error: function() { $result.empty(); }
            });
        }

        // Open the manual hours editor: every subject of the course with editable
        // theory/practical inputs. Save is only enabled when the numeric total
        // exactly equals the course duration hours (never exceeding it).
        function openSyllabusHoursEditor() {
            const dept = $('.department-choose-for-syllabus-view').val();
            const course = $('#syllabus-course-filter').val();
            if (!dept || !course) return;
            $.ajax({
                url: "{{ route('fetch-syllabus-by-department') }}",
                method: 'POST',
                data: { department: dept, course: course, _token: '{{ csrf_token() }}' },
                success: function(r) {
                    if (r.status != 200 || !r.data || r.data.length === 0) return;
                    const rows = r.data;
                    let html = '<div class="card border-0 shadow-sm mb-3"><div class="card-body">';
                    html += '<div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-2">';
                    html += '<h6 class="fze main-font mb-0 text-capitalize">Edit subject hours — <span class="text-capitalize">' + escapeHtml(course) + '</span></h6>';
                    html += '<span class="fze main-font" id="syllabus-hours-live-total"></span>';
                    html += '</div>';
                    html += '<div class="table-responsive"><table class="table table-bordered table-sm mb-2"><thead><tr>';
                    html += '<th class="fze main-font text-center">sl. no.</th><th class="fze main-font">subject</th><th class="fze main-font text-center">theory hours</th><th class="fze main-font text-center">practical hours</th>';
                    html += '</tr></thead><tbody>';
                    $.each(rows, function(i, s) {
                        html += '<tr data-id="' + s.id + '">';
                        html += '<td class="fze main-font text-center">' + (i + 1) + '</td>';
                        html += '<td class="fze main-font text-capitalize">' + escapeHtml(s.subject_name) + '</td>';
                        html += '<td><input type="text" class="form-control form-control-sm fze syl-hours-input" data-field="theory" value="' + escapeHtml(s.theory_max_hours) + '"></td>';
                        html += '<td><input type="text" class="form-control form-control-sm fze syl-hours-input" data-field="practical" value="' + escapeHtml(s.practical_max_hours) + '"></td>';
                        html += '</tr>';
                    });
                    html += '</tbody></table></div>';
                    html += '<div class="d-flex gap-2 justify-content-end">';
                    html += '<button type="button" class="btn btn-secondary btn-sm fze syl-hours-cancel-btn">Cancel</button>';
                    html += '<button type="button" class="btn btn-sm fze syl-hours-save-btn" style="background-color:#7a0202;color:#fff;" disabled>Save Hours</button>';
                    html += '</div></div></div>';
                    $('#syllabus-hours-editor').html(html).removeClass('d-none');
                    updateSyllabusHoursLiveTotal();
                }
            });
        }

        function updateSyllabusHoursLiveTotal() {
            let total = 0;
            $('#syllabus-hours-editor .syl-hours-input').each(function() {
                const v = String($(this).val() || '').trim();
                if (v !== '' && !isNaN(v) && isFinite(v)) total += parseInt(v, 10);
            });
            const $tot = $('#syllabus-hours-live-total');
            if (!$tot.length) return;
            const target = syllabusCourseHours;
            const ok = target !== null && target !== undefined && total === target;
            $tot.html('Total: <strong class="' + (ok ? 'text-success' : 'text-danger') + '">' + total + '</strong> / ' + (target || '?') + ' hrs' + (ok ? ' <i class="bi bi-check-circle text-success"></i>' : ' <small class="text-danger">(must equal course duration to save)</small>'));
            $('#syllabus-hours-editor .syl-hours-save-btn').prop('disabled', !ok);
        }

        $(document).on('click', '.edit-syllabus-hours-btn', openSyllabusHoursEditor);

        $(document).on('input', '#syllabus-hours-editor .syl-hours-input', updateSyllabusHoursLiveTotal);

        $(document).on('click', '.syl-hours-cancel-btn', function() {
            $('#syllabus-hours-editor').addClass('d-none').empty();
        });

        $(document).on('click', '.syl-hours-save-btn', function() {
            const btn = $(this);
            const course = $('#syllabus-course-filter').val();
            if (!course) return;
            const hours = [];
            $('#syllabus-hours-editor tbody tr').each(function() {
                hours.push({
                    id: $(this).data('id'),
                    theory: $(this).find('.syl-hours-input[data-field="theory"]').val(),
                    practical: $(this).find('.syl-hours-input[data-field="practical"]').val()
                });
            });
            btn.prop('disabled', true).html('<i class="fa-solid fa-spinner fa-spin me-1"></i> Saving...');
            $.ajax({
                url: "{{ route('syllabus-save-hours') }}",
                method: 'POST',
                data: { course: course, hours: hours, _token: '{{ csrf_token() }}' },
                success: function(r) {
                    if (r.status == 200) {
                        $('#syllabus-hours-editor').addClass('d-none').empty();
                        // Re-fetch fresh data so the note reflects the saved totals
                        syllabusCache = null;
                        $('#syllabus-course-filter').trigger('change');
                    } else {
                        alert(r.message || 'Failed to save hours.');
                        btn.prop('disabled', false).html('Save Hours');
                    }
                },
                error: function(xhr) {
                    const msg = (xhr.responseJSON && xhr.responseJSON.message) || 'Failed to save hours.';
                    alert(msg);
                    btn.prop('disabled', false).html('Save Hours');
                }
            });
        });

        // ─── Download All Syllabus PDF (full course) ─────────────────────────
        $(document).on('click', '#syllabus-download-all-btn', function() {
            const dept = $('.department-choose-for-syllabus-view').val();
            const course = $('#syllabus-course-filter').val();
            if (!dept || !course) {
                alert('Please select both department and course.');
                return;
            }
            const btn = $(this);
            btn.prop('disabled', true).html('<i class="fa-solid fa-spinner fa-spin me-1"></i> Generating...');

            // Use fetch API to get PDF blob — only open new tab when blob is ready
            const url = "{{ route('admin-syllabus-pdf') }}" + '?department=' + encodeURIComponent(dept) + '&course=' + encodeURIComponent(course);

            fetch(url, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(function(response) {
                if (!response.ok) throw new Error('Failed to generate PDF');
                return response.blob();
            })
            .then(function(blob) {
                const blobUrl = URL.createObjectURL(blob);
                // Only open new tab now that PDF blob is ready
                const pdfWindow = window.open(blobUrl, '_blank');
                if (!pdfWindow) {
                    // Fallback: if popup blocked, create a download link
                    const a = document.createElement('a');
                    a.href = blobUrl;
                    a.download = 'syllabus-' + dept + '-' + course + '.pdf';
                    document.body.appendChild(a);
                    a.click();
                    document.body.removeChild(a);
                }
                setTimeout(function() { URL.revokeObjectURL(blobUrl); }, 60000);
                btn.prop('disabled', false).html('<i class="fa-solid fa-file-pdf me-1"></i> Download All Syllabus');
            })
            .catch(function(err) {
                alert('Error generating PDF: ' + err.message);
                btn.prop('disabled', false).html('<i class="fa-solid fa-file-pdf me-1"></i> Download All Syllabus');
            });
        });

        $(document).on('click', '.delete-academic-course', function() {
            let id = $(this).data('id');

            $.ajax({
                url: "{{ route('delete-academic-course') }}",
                method: 'DELETE',
                data: {
                    id: id,
                    _token: "{{ csrf_token() }}"
                },
                success: function(response) {
                    if (response.status === 200) {
                        $(document).find('.show-result-view-admin-courses').html(`
                            <div class="alert alert-success fze alert-dismissible fade show" role="alert">
                                <strong>${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        `);
                        $('.department-choose-for-course-view').trigger('change');
                        FetchCourses();
                    } else {
                        $(document).find('.show-result-view-admin-courses').html(`
                            <div class="alert alert-danger fze alert-dismissible fade show" role="alert">
                                <strong>Something went wrong: ${response.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        `);
                    }
                },
                error: function(xhr) {
                    if (xhr.status === 422) {
                        $(document).find('.show-result-view-admin-courses').html(`
                            <div class="alert alert-danger fze alert-dismissible fade show" role="alert">
                                <strong>${xhr.responseJSON.message}</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        `);
                    } else if (xhr.status === 404) {
                        $(document).find('.show-result-view-admin-courses').html(`
                            <div class="alert alert-danger fze alert-dismissible fade show" role="alert">
                                <strong>Course Not Found!</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        `);
                    } else {
                        $(document).find('.show-result-view-admin-courses').html(`
                            <div class="alert alert-danger fze alert-dismissible fade show" role="alert">
                                <strong>An Unexpected Error Occured!</strong>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        `);
                    }
                }
            });
        });
        // ─── Programme Details Quill editors (lazy init, AFTER modal shown) ───
        var editProgrammeOverviewQuill, editProgrammeObjectivesQuill, editLearningOutcomesQuill, editCareerOpportunitiesQuill, editEmploymentSectorsQuill;

        $('#edit-academic-course-modal').on('shown.bs.modal', function() {
            if (!editProgrammeOverviewQuill) {
                editProgrammeOverviewQuill = new Quill('#edit-programme-overview-editor', {
                    theme: 'snow',
                    placeholder: 'Enter programme overview...',
                    modules: { toolbar: [ [{ 'header': [1, 2, 3, false] }], ['bold', 'italic', 'underline', 'strike'], [{ 'color': [] }, { 'background': [] }], [{ 'align': [] }], [{ 'list': 'ordered'}, { 'list': 'bullet' }], ['link', 'clean'] ] }
                });
                editProgrammeObjectivesQuill = new Quill('#edit-programme-objectives-editor', {
                    theme: 'snow',
                    placeholder: 'Enter programme objectives...',
                    modules: { toolbar: [ [{ 'header': [1, 2, 3, false] }], ['bold', 'italic', 'underline', 'strike'], [{ 'color': [] }, { 'background': [] }], [{ 'align': [] }], [{ 'list': 'ordered'}, { 'list': 'bullet' }], ['link', 'clean'] ] }
                });
                editLearningOutcomesQuill = new Quill('#edit-learning-outcomes-editor', {
                    theme: 'snow',
                    placeholder: 'Enter learning outcomes...',
                    modules: { toolbar: [ [{ 'header': [1, 2, 3, false] }], ['bold', 'italic', 'underline', 'strike'], [{ 'color': [] }, { 'background': [] }], [{ 'align': [] }], [{ 'list': 'ordered'}, { 'list': 'bullet' }], ['link', 'clean'] ] }
                });
                editCareerOpportunitiesQuill = new Quill('#edit-career-opportunities-editor', {
                    theme: 'snow',
                    placeholder: 'Enter career opportunities...',
                    modules: { toolbar: [ [{ 'header': [1, 2, 3, false] }], ['bold', 'italic', 'underline', 'strike'], [{ 'color': [] }, { 'background': [] }], [{ 'align': [] }], [{ 'list': 'ordered'}, { 'list': 'bullet' }], ['link', 'clean'] ] }
                });
                editEmploymentSectorsQuill = new Quill('#edit-employment-sectors-editor', {
                    theme: 'snow',
                    placeholder: 'Enter employment sectors...',
                    modules: { toolbar: [ [{ 'header': [1, 2, 3, false] }], ['bold', 'italic', 'underline', 'strike'], [{ 'color': [] }, { 'background': [] }], [{ 'align': [] }], [{ 'list': 'ordered'}, { 'list': 'bullet' }], ['link', 'clean'] ] }
                });
            }
            // Populate Quill editors from stored button data
            var storedBtn = $(this).data('currentCourseBtn');
            if (storedBtn) {
                editProgrammeOverviewQuill.root.innerHTML = decodeURIComponent(storedBtn.data('programme-overview') || '');
                editProgrammeObjectivesQuill.root.innerHTML = decodeURIComponent(storedBtn.data('programme-objectives') || '');
                editLearningOutcomesQuill.root.innerHTML = decodeURIComponent(storedBtn.data('learning-outcomes') || '');
                editCareerOpportunitiesQuill.root.innerHTML = decodeURIComponent(storedBtn.data('career-opportunities') || '');
                editEmploymentSectorsQuill.root.innerHTML = decodeURIComponent(storedBtn.data('employment-sectors') || '');
            }
        });

        $(document).on('click', '.update-academic-course', function() {
            let btn = $(this);
            let id            = btn.data('id');
            let department    = btn.data('department');
            let coursename    = btn.data('coursename');
            let shortname     = btn.data('shortname');
            let eligibility   = btn.data('eligibility');
            let duration      = btn.data('duration');
            let coursehours   = btn.data('coursehours');
            let semoryear     = btn.data('semoryear');
            let semyearcount  = btn.data('semyearcount');
            let admissionfee  = btn.data('admissionfee');
            let registrationfee = btn.data('registrationfee');
            let semyearlyfee  = btn.data('semyearlyfee');
            let totalfee      = btn.data('totalfee');

            let form = $('#update-academic-course-form');
            form.find('#id').val(id);
            form.find('#department-name').val(department);
            form.find('#course-name').val(coursename);
            form.find('#short-name').val(shortname);
            // The stored eligibility may not exist in the master list (e.g. it was
            // renamed/removed after the course was saved) — add it as an option so
            // the actual stored value is visible and can be saved back unchanged.
            var $eligSel = form.find('#choose-eligibility');
            var eligMatched = false;
            $eligSel.find('option').each(function() {
                if ($(this).val() === eligibility) eligMatched = true;
            });
            if (!eligMatched && eligibility) {
                $eligSel.append('<option value="' + escapeHtml(eligibility) + '">' + escapeHtml(eligibility) + '</option>');
            }
            $eligSel.val(eligibility);
            form.find('#choose-duration').val(duration);
            form.find('#course-hours').val(coursehours);
            form.find('#choose-sem-or-year').val(semoryear);
            form.find('#choose-sem-or-year-count').val(semyearcount);
            form.find('#academic-admission-fees').val(admissionfee);
            form.find('#academic-registration-fees').val(registrationfee);
            form.find('#academic-semoryearly-fees').val(semyearlyfee);
            form.find('#academic-total-fees').val(totalfee);

            // Store the button reference for use after modal is shown
            $('#edit-academic-course-modal').data('currentCourseBtn', btn);
        });

        // Track current page for course view pagination
        let currentCoursePage = 1;

        $(document).on('submit', '#update-academic-course-form', function(e) {
            e.preventDefault();
            // Sync Quill editors to hidden fields before serializing
            if (editProgrammeOverviewQuill) {
                $('#edit-programme-overview').val(editProgrammeOverviewQuill.root.innerHTML);
                $('#edit-programme-objectives').val(editProgrammeObjectivesQuill.root.innerHTML);
                $('#edit-learning-outcomes').val(editLearningOutcomesQuill.root.innerHTML);
                $('#edit-career-opportunities').val(editCareerOpportunitiesQuill.root.innerHTML);
                $('#edit-employment-sectors').val(editEmploymentSectorsQuill.root.innerHTML);
            }

            $.ajax({
                url: "{{ route('update-academic-course') }}",
                method: 'PATCH',
                data: $(this).serialize(),
                success: function(response) {
                    if (response.status == 200) {
                        $('#edit-academic-course-modal').modal('hide');
                        // Stay on same page instead of resetting to page 1
                        loadCoursesForPage(lastSelectedDept, currentCoursePage, $('.course-search-input').val());
                    }
                },
                error: function(xhr) {
                    let msg = 'Something went wrong. Please try again.';
                    if (xhr.responseJSON && xhr.responseJSON.errors) {
                        msg = Object.values(xhr.responseJSON.errors).flat().join('<br>');
                    } else if (xhr.responseJSON && xhr.responseJSON.message) {
                        msg = xhr.responseJSON.message;
                    }
                    $(document).find('.result-update-academic-course-form').html(`
                        <div class="alert alert-danger fze alert-dismissible fade show" role="alert">
                            <strong>${msg}</strong>
                            <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    `);
                    // Fixed-position toast — visible even if the user is scrolled
                    // down within the form/modal when they clicked submit.
                    showLiveToast('danger', 'Error', msg.replace(/<[^>]*>/g, ' ').replace(/\s+/g, ' ').trim());
                }
            });
        });

        initDataTableOnShow('.nav-admin-old-marksentry', '.old-admin-application-table');
        initDataTableOnShow('.nav-admin-226-marksentry', '.old-admin-application-table');
        initDataTableOnShow('.nav-institute-add', '.institute-table');
        initDataTableOnShow('.nav-institute-view', '.institute-view-table');

        // ═══════════════════════════════════════════════════════════════
        // VIEW INSTITUTE MODAL
        // ═══════════════════════════════════════════════════════════════
        $(document).on('click', '.view-institute-btn', function() {
            var btn = $(this);
            var name = btn.data('name');
            var code = btn.data('code');
            var email = btn.data('email');
            var phone = btn.data('phone');
            var address = btn.data('address');
            var start = btn.data('start');
            var end = btn.data('end');
            var years = btn.data('years');
            var status = btn.data('status');
            var fee = btn.data('fee');
            var logo = btn.data('logo');
            var instId = btn.data('id');
            var headName = btn.data('head-name');
            var headPosition = btn.data('head-position');
            var headAadhaar = btn.data('head-aadhaar');
            var headPan = btn.data('head-pan');
            var headPic = btn.data('head-pic');
            var affType = btn.data('aff-type');
            var affScope = btn.data('aff-scope');
            var affLevel = btn.data('aff-level');

            $('#view-inst-name').text(name || '—');
            $('#view-inst-code').text(code || '—');
            $('#view-inst-email').text(email || '—');
            $('#view-inst-phone').text(phone || '—');
            $('#view-inst-address').text(address || '—');
            // Format dates as dd/mm/yyyy
            function toDDMMYYYY(d) { if (!d || d === '—' || d === '' || d === null || d === undefined) return '—'; var dateOnly = d.split(' ')[0]; var p = dateOnly.split('-'); return p.length === 3 ? p[2] + '/' + p[1] + '/' + p[0] : d; }
            $('#view-inst-start').text(toDDMMYYYY(start));
            $('#view-inst-end').text(toDDMMYYYY(end));
            $('#view-inst-years').text(years !== '—' ? years + ' Year(s)' : '—');
            $('#view-inst-fee').text(fee || '—');

            // Head details
            $('#view-head-name').text(headName !== '—' ? headName : '—');
            $('#view-head-position').text(headPosition !== '—' ? headPosition : '—');

            // Affiliation details
            $('#view-inst-aff-type').text(affType || '—');
            $('#view-inst-aff-scope').text(affScope || '—');
            $('#view-inst-aff-level').text(affLevel || '—');
            if (headAadhaar && headAadhaar !== '—') {
                $('#view-head-aadhaar-link').attr('href', headAadhaar).show();
                $('#view-no-head-aadhaar').hide();
            } else {
                $('#view-head-aadhaar-link').hide();
                $('#view-no-head-aadhaar').show();
            }
            if (headPan && headPan !== '—') {
                $('#view-head-pan-link').attr('href', headPan).show();
                $('#view-no-head-pan').hide();
            } else {
                $('#view-head-pan-link').hide();
                $('#view-no-head-pan').show();
            }
            if (headPic && headPic !== '—') {
                $('#view-head-pic').attr('src', headPic).show();
                $('#view-no-head-pic').hide();
            } else {
                $('#view-head-pic').hide();
                $('#view-no-head-pic').css('display', 'flex').show();
            }

            // Status badge
            var badge = $('#view-inst-status-badge');
            if (status === 'active') {
                badge.text('Active').css('background-color', '#28a745');
            } else {
                badge.text('Inactive').css('background-color', '#dc3545');
            }

            // Logo
            if (logo) {
                $('#view-inst-logo').attr('src', logo).show();
                $('#view-inst-no-logo').hide();
            } else {
                $('#view-inst-logo').hide();
                $('#view-inst-no-logo').show();
            }

            // Edit button - store ID for later use
            $('#view-inst-edit-btn').data('id', instId);

            // Show modal
            new bootstrap.Modal(document.getElementById('viewInstituteModal')).show();
        });

        // Edit from view modal
        $('#view-inst-edit-btn').on('click', function() {
            var id = $(this).data('id');
            bootstrap.Modal.getInstance(document.getElementById('viewInstituteModal')).hide();
            setTimeout(function() {
                $('.edit-institute-btn[data-id="' + id + '"]').click();
            }, 500);
        });

        // ═══════════════════════════════════════════════════════════════
        // AFFILIATION CERTIFICATE
        // ═══════════════════════════════════════════════════════════════
        $(document).on('click', '.affiliation-cert-btn', function() {
            var btn = $(this);
            var name = btn.data('name');
            var code = btn.data('code');
            var id = btn.data('id');

            window.open('/admin/institute/affiliation-certificate/' + id, '_blank');
        });
        initDataTableOnShow('.nav-old-students', '.old-application-student-table');

        initDataTableOnShow('.nav-institute-marksentry', '.admin-institute-marksentry-table');

        function showPassoutResult(message, type = 'success') {
            $(document).find('.passout-result-view').html(`
                <div class="alert alert-${type} fze alert-dismissible fade show" role="alert">
                    <strong>${message}</strong>
                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            `);
        }

        function renderPassoutTables(data) {
            var passouts = data.passouts || [];
            var pending = passouts.filter(function(p) { return p.status === 'pending'; });
            var approved = passouts.filter(function(p) { return p.status === 'approved'; });
            var rejected = passouts.filter(function(p) { return p.status === 'rejected'; });

            var pendingRows = pending.length
                ? pending.map(function(p) {
                    return '<tr><td>' + p.enrollment_no + '</td><td>' + p.student_name + '</td><td>' + p.course_name + '</td><td>' + p.institute_name + '</td><td>' + p.student_type + '</td><td>' + p.requested_at + '</td><td><button class="btn btn-success btn-sm approve-passout-btn" data-id="' + p.id + '">Approve</button> <button class="btn btn-danger btn-sm reject-passout-btn" data-id="' + p.id + '">Reject</button></td></tr>';
                }).join('')
                : '<tr><td colspan="7" class="text-center text-muted fze">No pending passout applications.</td></tr>';
            $('#passout-pending-body').html(pendingRows);

            var approvedRows = approved.length
                ? approved.map(function(p) {
                    return '<tr><td>' + p.enrollment_no + '</td><td>' + p.student_name + '</td><td>' + p.course_name + '</td><td>' + (p.passout_year || '-') + '</td><td><a href="{{ url("passout/consolidated-marksheet") }}/' + p.enrollment_no + '" target="_blank" class="btn btn-primary btn-sm fze">Marksheet</a> <a href="{{ url("passout/migration-card") }}/' + p.enrollment_no + '" target="_blank" class="btn btn-info btn-sm fze">Migration</a> <a href="{{ url("passout/transcript-card") }}/' + p.enrollment_no + '" target="_blank" class="btn btn-secondary btn-sm fze">Transcript</a></td></tr>';
                }).join('')
                : '<tr><td colspan="5" class="text-center text-muted fze">No approved passout students yet.</td></tr>';
            $('#passout-approved-body').html(approvedRows);

            var rejectedRows = rejected.length
                ? rejected.map(function(p) {
                    return '<tr><td>' + p.enrollment_no + '</td><td>' + p.student_name + '</td><td>' + p.course_name + '</td><td>' + (p.rejected_reason || '-') + '</td><td>' + p.requested_at + '</td></tr>';
                }).join('')
                : '<tr><td colspan="5" class="text-center text-muted fze">No rejected passout applications.</td></tr>';
            $('#passout-rejected-body').html(rejectedRows);
        }

        function fetchPassoutStudents() {
            $.get("{{ route('fetch-passout-students') }}", function(response) {
                if (response.status === 200) {
                    renderPassoutTables(response);
                }
            });
        }

        $(document).on('click', '.nav-testimonials-content', function() {
            fetchTestimonialsContent();
        });

        $(document).on('click', '.nav-passout-apply, .nav-passout-pending, .nav-passout-approved, .nav-passout-rejected', function() {
            fetchPassoutStudents();
        });

        // ─── Passout Search & Actions ───────────────────────
        (function() {
            function loadInstituteFilter() {
                $.get("{{ route('admin-institutes-list') }}", function(data) {
                    var options = '<option value="">All Institutes / Admin-Direct Students</option>';
                    (data.institutes || []).forEach(function(inst) {
                        options += '<option value="' + inst.id + '">' + inst.institute_name + '</option>';
                    });
                    $('#passout-institute-filter').html(options);
                });
            }
            loadInstituteFilter();

            var passoutSearchTimer = null;
            $(document).on('input', '#passout-search-input', function() {
                clearTimeout(passoutSearchTimer);
                var term = $(this).val().trim();
                var instituteId = $('#passout-institute-filter').val();
                if (term.length < 2 && !instituteId) { $('#passout-search-results').html(''); return; }
                passoutSearchTimer = setTimeout(function() {
                    $.get("{{ route('admin-passout-search') }}", { query: term, institute_id: instituteId || null }, function(data) {
                        var html = '';
                        if (!data.candidates || data.candidates.length === 0) {
                            html = '<p class="fze main-font text-muted">No matching students found.</p>';
                        } else {
                            html = '<div class="list-group mt-2">';
                            data.candidates.forEach(function(c) {
                                html += '<button type="button" class="list-group-item list-group-item-action passout-candidate-pick fze main-font" data-enrollment="' + c.enrollment_no + '"><strong>' + c.name + '</strong> &mdash; ' + c.enrollment_no + (c.institute_name ? ' &mdash; ' + c.institute_name : ' &mdash; Admin Direct') + ' &mdash; ' + c.course_name + '</button>';
                            });
                            html += '</div>';
                        }
                        $('#passout-search-results').html(html);
                    });
                }, 350);
            });

            $(document).on('change', '#passout-institute-filter', function() {
                $('#passout-search-input').trigger('input');
            });

            $(document).on('click', '.passout-candidate-pick', function() {
                var enroll = $(this).data('enrollment');
                $('#passout-search-results').html('');
                $.get("{{ url('passout/check') }}/" + enroll, function(data) {
                    if (data.eligible) {
                        var preview = '';
                        if (data.result_preview) {
                            preview = '<p class="mb-1 mt-2"><strong>Result:</strong> ' + data.result_preview.percentage + '% | ' + data.result_preview.division + ' | ' + data.result_preview.result + '</p>';
                        }
                        $('#eligibility-result').show().html('<div class="alert alert-success fze"><h6 class="fw-bold">Eligible for Passout</h6><p class="mb-1">Name: <strong>' + data.student.name + '</strong></p><p class="mb-1">Course: <strong>' + data.course_name + '</strong></p><p class="mb-1">Years: <strong>' + data.marksheet_years_entered + '/' + data.course_duration_years + '</strong></p>' + preview + '<button class="btn web-btn-2 btn-sm mt-2 confirm-direct-passout-btn fze" data-enrollment="' + enroll + '">Confirm Passout</button></div>');
                        $('.passout-direct-result').html('');
                    } else {
                        var reasons = (data.reasons_blocked || []).map(function(r) { return '<li>' + r + '</li>'; }).join('');
                        $('#eligibility-result').show().html('<div class="alert alert-danger fze"><h6 class="fw-bold">Not Eligible</h6><ul class="mb-0">' + reasons + '</ul></div>');
                        $('.passout-direct-result').html('');
                    }
                }).fail(function() {
                    $('#eligibility-result').show().html('<div class="alert alert-danger fze">Eligibility check failed.</div>');
                });
            });

            $(document).on('click', '.confirm-direct-passout-btn', function() {
                var enroll = $(this).data('enrollment');
                var btn = $(this);
                btn.prop('disabled', true).text('Processing...');
                $.ajax({
                    url: '{{ route("admin-passout-direct") }}',
                    method: 'POST',
                    data: { _token: '{{ csrf_token() }}', enrollment_no: enroll },
                    success: function(data) {
                        if (data.status === 200) {
                            $('.passout-direct-result').html('<div class="alert alert-success fze">' + data.message + '</div>');
                            $('#eligibility-result').hide();
                            fetchPassoutStudents();
                        } else {
                            $('.passout-direct-result').html('<div class="alert alert-danger fze">' + data.message + '</div>');
                        }
                        btn.prop('disabled', false).text('Confirm Passout');
                    },
                    error: function(xhr) {
                        var msg = 'Passout failed.';
                        try { var r = JSON.parse(xhr.responseText); msg = r.message || msg; } catch(e) {}
                        $('.passout-direct-result').html('<div class="alert alert-danger fze">' + msg + '</div>');
                        btn.prop('disabled', false).text('Confirm Passout');
                    }
                });
            });

            $(document).on('click', '.approve-passout-btn', function() {
                var id = $(this).data('id');
                if (!confirm('Approve this passout?')) return;
                var btn = $(this);
                btn.prop('disabled', true).text('...');
                $.ajax({
                    url: '{{ url("passout/approve") }}/' + id,
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    success: function(data) {
                        alert(data.message);
                        btn.prop('disabled', false).text('Approve');
                        fetchPassoutStudents();
                    },
                    error: function() { btn.prop('disabled', false).text('Approve'); }
                });
            });

            $(document).on('click', '.reject-passout-btn', function() {
                $('#reject-passout-id').val($(this).data('id'));
                $('#reject-passout-reason').val('');
                $('.reject-passout-result').html('');
                $('#rejectPassoutModal').modal('show');
            });

            $('#confirm-reject-passout').on('click', function() {
                var id = $('#reject-passout-id').val();
                var reason = $('#reject-passout-reason').val().trim();
                if (reason.length < 10) {
                    $('.reject-passout-result').html('<div class="alert alert-danger fze">Reason must be at least 10 characters.</div>');
                    return;
                }
                var btn = $(this);
                btn.prop('disabled', true).text('...');
                $.ajax({
                    url: '{{ url("passout/reject") }}/' + id,
                    method: 'POST',
                    data: { _token: '{{ csrf_token() }}', rejection_reason: reason },
                    success: function(data) {
                        $('.reject-passout-result').html('<div class="alert alert-success fze">' + data.message + '</div>');
                        setTimeout(function() { $('#rejectPassoutModal').modal('hide'); }, 1000);
                        fetchPassoutStudents();
                        btn.prop('disabled', false).text('Confirm Reject');
                    },
                    error: function(xhr) {
                        var msg = 'Failed.';
                        try { var r = JSON.parse(xhr.responseText); msg = r.message || msg; } catch(e) {}
                        $('.reject-passout-result').html('<div class="alert alert-danger fze">' + msg + '</div>');
                        btn.prop('disabled', false).text('Confirm Reject');
                    }
                });
            });
        })();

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
            if (typeof filterAdmissionSessions === 'function') filterAdmissionSessions(val);
            $.ajax({
                url: "{{ route('course-fetch') }}",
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
                            $('#applicant-course').append(`
                                    <option value="${value.academic_course_name}"
                                        data-fees="${value.academic_total_fees || ''}"
                                        data-eligibility="${value.choose_eligibility || ''}"
                                        data-duration="${value.choose_duration || ''}"
                                        data-admission-fees="${value.academic_admission_fees || ''}"
                                        data-registration-fees="${value.academic_registration_fees || ''}"
                                        data-semyearly-fees="${value.academic_semoryearly_fees || ''}"
                                        class="text-capitalize main-font fze">${value.academic_course_name}</option>
                                `);
                        });
                    } else {
                        $('#applicant-course').append(`
                                    <option value="" class="text-capitalize main-font fze">Choose Department first!</option>
                                `);
                    }
                }
            });
        });

        $(this).on('submit', '#controller-signature', function(e) {
            e.preventDefault();
            let form = $(this);
            let btn = form.find('button[type="submit"]');
            btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span>');
            $.ajax({
                url: "{{ route('add-signature') }}",
                method: 'POST',
                data: new FormData(this),
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.status == 200) {
                        form.trigger('reset');
                        form.find('.controller-signature-result-view').html(`
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <strong>${response.message}</strong>
                        <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        `);
                        // Update helper text on the form fields
                        if (response.data) {
                            var sign = response.data;
                            var fields = [
                                'examination_controller',
                                'prepared_by',
                                'checked_by',
                                'verified_by',
                                'director_academics',
                                'stamp_pic'
                            ];
                            fields.forEach(function(f) {
                                var inputName = f.replace(/_/g, '-');
                                var input = form.find('input[name="' + inputName + '"]');
                                var parent = input.closest('.mb-3');
                                parent.find('small').remove();
                                if (sign[f]) {
                                    parent.append('<small class="text-success fze mt-1 d-block"><i class="bi bi-check-circle-fill me-1"></i>Already uploaded</small>');
                                } else {
                                    parent.append('<small class="text-muted fze mt-1 d-block"><i class="bi bi-dash-circle me-1"></i>Not uploaded yet</small>');
                                }
                            });
                            // Rebuild the sign data table below
                            var baseUrl = '{{ url('storage') }}';
                            var tableBody = $('.nav-add-sign-view .table tbody');
                            if (tableBody.length) {
                                tableBody.empty();
                                var tr = $('<tr>');
                                fields.forEach(function(f) {
                                    var td = $('<td class="text-center">');
                                    if (sign[f]) {
                                        var imgH = f === 'stamp_pic' ? 60 : 45;
                                        td.html('<a href="' + baseUrl + '/' + sign[f] + '" target="_blank"><img src="' + baseUrl + '/' + sign[f] + '" alt="' + f + '" style="height:' + imgH + 'px;max-width:120px;"></a>');
                                    } else {
                                        td.html('<span class="text-muted main-font fze">Not uploaded</span>');
                                    }
                                    tr.append(td);
                                });
                                tableBody.append(tr);
                            }
                        }
                        // Auto-dismiss success alert after 4 seconds
                        setTimeout(function() {
                            form.find('.alert').alert('close');
                        }, 4000);
                    }
                },
                error: function(xhr) {
                    let responsemessage = 'Unable to save signatures right now. Please try again.';
                    if (xhr.responseJSON) {
                        if (xhr.responseJSON.errors) {
                            responsemessage = Object.values(xhr.responseJSON.errors).flat().join('<br>');
                        } else if (xhr.responseJSON.message) {
                            responsemessage = xhr.responseJSON.message;
                        }
                    }
                    form.find('.controller-signature-result-view').html(`
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>${responsemessage}</strong>
                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    `);
                },
                complete: function() {
                    btn.prop('disabled', false).html('Submit');
                }
            });
        });

        // Admin old-student admission — department → course from the ACADEMIC OLD module
        // (clg_skill_development, via academics-old-fetch-courses-by-dept).
        $(this).on('change', '#old-course-department', function() {
            let val = $(this).val();
            $('#old-course').html('<option value="">Choose Course</option>');
            $('#old-months').html('<option value="">Choose Months</option>');
            if (!val) return;
            $.ajax({
                url: "{{ route('academics-old-fetch-courses-by-dept') }}",
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    department: val
                },
                success: function(response) {
                    if (response.courses && response.courses.length) {
                        $('#old-course').html('<option value="">Choose Course</option>');
                        $.each(response.courses, function(index, value) {
                            $('#old-course').append(`
                                    <option value="${value.course}" class="text-capitalize main-font fze">${value.course}</option>
                                `);
                        });
                    } else {
                        $('#old-course').html('<option value="" class="text-capitalize main-font fze">No course found</option>');
                    }
                }
            });
        });

        // Admin old-student admission — batch months (batch_schedule_old) for course + session
        function loadAdminOldBatchMonths() {
            var dept = $('#old-course-department').val();
            var course = $('#old-course').val();
            var session = $('#old-session').val();
            if (!dept || !course || !session) {
                $('#old-months').html('<option value="">Choose Months</option>');
                return;
            }
            $.ajax({
                url: "{{ route('admin-old-batch-months-fetch') }}",
                method: 'GET',
                data: { department: dept, course: course, session: session },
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

        // Year dropdown mirrors the session (2025-2026 → 2025, 2026) — like the new admission form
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

        $(document).on('change', '#old-session, #old-course', function() { loadAdminOldBatchMonths(); populateYearFromSessionSelect('#old-session', '#old-year'); });

        // Admin old student admission — show the old center fee allotted to the selected
        // institute (old_center_fee_type → old_center_fees), not session based.
        function fetchAdminOldFeePreview() {
            const course = $('#old-course').val();
            const centre = $('#old-centre').val();
            if (!course || !centre) {
                $('#admin-old-fee-preview').hide();
                return;
            }
            $.get("{{ route('admin-old-student-resolve-fee') }}", { course: course, centre: centre }, function(res) {
                if (res.status === 200 && res.has_center_fee) {
                    const amount = '\u20B9' + parseFloat(res.fee).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                    $('#admin-old-fee-preview-amount').text(amount);
                    $('#admin-old-fee-preview-label').text('— ' + (res.fee_label || ''));
                    $('#admin-old-fee-preview').show();
                } else {
                    $('#admin-old-fee-preview-amount').text('\u20B90.00');
                    $('#admin-old-fee-preview-label').text('— ' + (res.fee_label || 'No fee configured'));
                    $('#admin-old-fee-preview').show();
                }
            }).fail(function() {
                $('#admin-old-fee-preview').hide();
            });
        }

        $(document).on('change', '#old-course, #old-centre', function() {
            fetchAdminOldFeePreview();
        });

        $(this).on('submit', '#old-student-admission', function(e) {
            e.preventDefault();
            let form = $(this);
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
            $.ajax({
                url: "{{ route('old-student-admission') }}",
                method: 'POST',
                data: new FormData(this),
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.status == 200) {
                        form.trigger('reset');
                        $('#admin-old-fee-preview').hide();
                        const alertClass = response.wallet_warning ? 'alert-warning' : 'alert-success';
                        form.find('.result-old-student-admission').html(`
                            <div class="alert ${alertClass} fze alert-dismissible fade show" role="alert">
                                ${response.message}
                                <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        `);
                        showLiveToast(response.wallet_warning ? 'warning' : 'success', response.wallet_warning ? 'Insufficient Wallet' : 'Success', response.wallet_warning ? (response.message + ' ' + response.wallet_warning) : response.message);
                        // Refresh the marks-entry list so the new student appears there
                        // without a page reload (the table is server-rendered at load).
                        loadAdminOldMarksEntryTable();
                    }
                },
                error: function(xhr) {
                    let message = 'Something went wrong. Please try again.';
                    if (xhr.status === 422) {
                        const errors = xhr.responseJSON.errors;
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

        $('.old-applicant-payment-mode').hide();
        $('.old-applicant-payment-mode-online').hide();
        $('.old-applicant-payment-mode-offline').hide();
        $(document).on('click', '.old-applicant-payment-done', function() {
            $('.old-applicant-payment-mode').slideToggle();
        });
        $(document).on('click', '.old-applicant-payment-mode-online-form', function() {
            $('.old-applicant-payment-mode-offline').hide();
            $('.old-applicant-payment-mode-online').slideToggle();
        });
        $(document).on('click', '.old-applicant-payment-mode-offline-form', function() {
            $('.old-applicant-payment-mode-online').hide();
            $('.old-applicant-payment-mode-offline').slideToggle();
        });

        $(this).on('click', '.institute-approved-btn', function() {
            let id = $(this).data('id');
            let btn = $(this);
            btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span>');
            $.post({
                url: "{{ route('approved-center-admission') }}",
                data: { id: id, _token: '{{ csrf_token() }}' },
                success: function(response) {
                    btn.prop('disabled', false).html('<i class="bi bi-check-circle"></i> Approve');
                    if (response.status == 200) {
                        let html = `<div class="alert alert-success fze alert-dismissible fade show" role="alert">
                                <strong>${response.message}</strong>
                                <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>`;
                        $(document).find('.result-centre-admission-table').html(html);
                        loadAdminInstPending();
                        loadAdminInstApproved();
                    }
                },
                error: function(xhr) {
                    btn.prop('disabled', false).html('<i class="bi bi-check-circle"></i> Approve');
                    let msg = 'Something went wrong.';
                    if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.status === 'insufficient_wallet') {
                        msg = xhr.responseJSON.message;
                    } else if (xhr.responseJSON && xhr.responseJSON.message) {
                        msg = xhr.responseJSON.message;
                    }
                    $(document).find('.result-centre-admission-table').html(
                        '<div class="alert alert-danger fze alert-dismissible fade show" role="alert">'
                        + '<strong><i class="bi bi-exclamation-triangle me-2"></i>' + msg + '</strong>'
                        + '<button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>'
                        + '</div>'
                    );
                    showLiveToast('danger', 'Approval Blocked', msg);
                }
            });
        });

        $(this).on('click', '.institute-reject-btn', function() {
            let id = $(this).data('id');
            $(document).find('#student-institute-id').val(id);
        });

        $('#reject-institute-studentmodal .save-institute-reject-reason').on('click', function() {
            const val = $('#reject-institute-studentmodal #reject-institute-studentreason').val();
            const id = $('#reject-institute-studentmodal #student-institute-id').val();
            $.ajax({
                url: "{{ route('reject-institute-admission') }}",
                method: "POST",
                data: { id: id, val: val, _token: '{{ csrf_token() }}' },
                success: function(response) {
                    if (response.status === 200) {
                        $('.show-result-institute-application').html(`
                            <div class="alert alert-success fze alert-dismissible fade show" role="alert">
                                <strong>${response.message}</strong>
                                <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        `);
                        $('#reject-institute-studentmodal').modal('hide');
                        loadAdminInstPending();
                        loadAdminInstRejected();
                    }
                },
                error: function(xhr) {
                    try {
                        let response = JSON.parse(xhr.responseText);
                        $('.show-result-institute-application').html(`
                            <div class="alert alert-danger fze alert-dismissible fade show" role="alert">
                                <strong>${response.message ?? response.error}</strong>
                                <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        `);
                    } catch (e) {
                        $('.show-result-institute-application').html(`
                            <div class="alert alert-danger fze alert-dismissible fade show" role="alert">
                                <strong>Unexpected error occurred</strong>
                                <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        `);
                    }
                }
            });
        });

        $(this).on('click', '.institute-delete-btn', function() {
            let id = $(this).data('id');
            $.post({
                url: "{{ route('delete-institute-admission') }}",
                data: { id: id, _token: '{{ csrf_token() }}' },
                success: function(response) {
                    if (response.status == 200) {
                        const toastEl = document.getElementById('liveToast');
                        if (toastEl) {
                            toastEl.querySelector('.heading-toast').textContent = 'Success';
                            toastEl.querySelector('.toast-body').textContent = response.message;
                            const toast = new bootstrap.Toast(toastEl);
                            toast.show();
                        }
                    }
                }
            });
        });

        // Timetable & Semester department → course fetch
        function fetchCoursesForSelect(deptSelector, courseSelector) {
            $(document).on('change', deptSelector, function() {
                let val = $(this).val();
                $.ajax({
                    url: "{{ route('course-fetch') }}",
                    method: 'POST',
                    data: { _token: '{{ csrf_token() }}', department: val },
                    success: function(response) {
                        $(courseSelector).html('<option value="">Choose Course</option>');
                        if (response.status == 200) {
                            $.each(response.course, function(i, v) {
                                $(courseSelector).append(`<option value="${v.academic_course_name}" data-duration="${v.choose_duration || ''}" class="text-capitalize main-font fze">${v.academic_course_name}</option>`);
                            });
                        }
                    }
                });
            });
        }
        fetchCoursesForSelect('#semester-department', '#semester-course');

        // Batch Schedule: Department → Course (direct binding like student portal)
        $('#batch-department').on('change', function() {
            let val = $(this).val();
            $.ajax({
                url: "{{ route('course-fetch') }}",
                method: 'POST',
                data: { _token: '{{ csrf_token() }}', department: val },
                success: function(response) {
                    $('#batch-course').html('<option value="">Choose Course</option>');
                    if (response.status == 200) {
                        $.each(response.course, function(i, v) {
                            $('#batch-course').append(`<option value="${v.academic_course_name}" data-duration="${v.choose_duration || ''}" class="text-capitalize main-font fze">${v.academic_course_name}</option>`);
                        });
                    }
                }
            });
        });

        window.refreshBatchSessionOptions = function() {
            const course = $('#batch-course').val();
            $('#batch-session').html('<option value="">Loading sessions...</option>');
            $.get("{{ route('academics-fetch-sessions') }}", { course: course }, function(data) {
                if (!Array.isArray(data)) {
                    $('#batch-session').html('<option value="">No sessions available</option>');
                    return;
                }

                let options = '<option value="">Choose Session</option>';
                data.filter(sess => sess.status === 'active').forEach(function(sess) {
                    options += `<option value="${sess.session_name}">${sess.session_name}</option>`;
                });

                if (options === '<option value="">Choose Session</option>') {
                    options = '<option value="">All sessions added for this course</option>';
                }
                $('#batch-session').html(options);
            }).fail(function() {
                $('#batch-session').html('<option value="">Unable to load sessions</option>');
            });
        }

        $('#batch-course').on('change', function() {
            $('#batch-session').html('<option value="">Choose Session</option>');
            refreshBatchSessionOptions();
        });

        $('#batch-session').on('focus', function() {
            refreshBatchSessionOptions();
        });

        // Session form submit
        $(document).on('submit', '#academics-session-form', function(e) {
            e.preventDefault();
            const sessionId = $('#session-id').val();
            const isEdit = sessionId !== '';
            const url = isEdit
                ? "{{ route('academics-update-session', ['id' => '__ID__']) }}".replace('__ID__', sessionId)
                : "{{ route('academics-add-session') }}";
            const method = isEdit ? 'PATCH' : 'POST';
            const form = $(this);
            const startDate = convertDateToIso(form.find('[name="session-start-date"]').val());
            const endDate = convertDateToIso(form.find('[name="session-end-date"]').val());
            const data = form.serializeArray().map(function(field) {
                if (field.name === 'session-start-date') field.value = startDate;
                if (field.name === 'session-end-date') field.value = endDate;
                return field;
            });

            $.ajax({
                url: url,
                method: method,
                data: $.param(data),
                success: function(response) {
                    if (response.status == 200) {
                        $('.academics-session-form-result').html(`<div class="alert alert-success alert-dismissible fade show fze"><strong>${response.message}</strong><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>`);
                        $('#academics-session-form')[0].reset();
                        $('#session-id').val('');
                        $('#session-form-submit').text('Save Session');
                        $('#session-form-cancel').addClass('d-none');
                        fetchSessionIndex();
                    }
                },
                error: function(xhr) {
                    let msg = Object.values(xhr.responseJSON.errors ?? {}).flat().join('<br>') || xhr.responseJSON.message || 'Something went wrong.';
                    $('.academics-session-form-result').html(`<div class="alert alert-danger alert-dismissible fade show fze"><strong>${msg}</strong><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>`);
                }
            });
        });

$(document).on('click', '.edit-session-btn', function() {
    const $btn = $(this);
    $('#edit-session-id').val($btn.data('id'));
    $('#edit-session-name').val($btn.data('name'));
    $('#edit-session-start-date').val(formatDateForDisplay($btn.data('start')));
    $('#edit-session-end-date').val(formatDateForDisplay($btn.data('end')));
    $('#edit-session-status').val($btn.data('status'));
    $('.edit-session-modal-result').html('');
    new bootstrap.Modal(document.getElementById('edit-session-modal')).show();
});

        $(document).on('click', '#edit-session-save-btn', function() {
            const id = $('#edit-session-id').val();
            const name = $('#edit-session-name').val();
            const startDate = convertDateToIso($('#edit-session-start-date').val());
            const endDate = convertDateToIso($('#edit-session-end-date').val());
            const status = $('#edit-session-status').val();
            const btn = $(this);

            if (!name || !startDate || !endDate || !status) {
                $('.edit-session-modal-result').html('<div class="alert alert-danger fze">Please fill all fields.</div>');
                return;
            }

            btn.prop('disabled', true).html('<i class="bi bi-hourglass-split me-2"></i>Saving...');

            $.ajax({
                url: "{{ route('academics-update-session', ['id' => '__ID__']) }}".replace('__ID__', id),
                method: 'PATCH',
                data: {
                    _token: '{{ csrf_token() }}',
                    'session-name': name,
                    'session-start-date': startDate,
                    'session-end-date': endDate,
                    'session-status': status,
                },
                success: function(response) {
                    btn.prop('disabled', false).html('<i class="bi bi-save me-2"></i>Save Changes');
                    if (response.status === 200) {
                        $('.edit-session-modal-result').html('<div class="alert alert-success fze">' + response.message + '</div>');
                        fetchSessionIndex();
                        setTimeout(function() { $('#edit-session-modal').modal('hide'); }, 1000);
                    } else {
                        $('.edit-session-modal-result').html('<div class="alert alert-danger fze">' + (response.message || 'Update failed.') + '</div>');
                    }
                },
                error: function(xhr) {
                    btn.prop('disabled', false).html('<i class="bi bi-save me-2"></i>Save Changes');
                    const msg = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'An error occurred.';
                    $('.edit-session-modal-result').html('<div class="alert alert-danger fze">' + msg + '</div>');
                }
            });
        });

        // Index fetch functions
        function fetchSessionIndex() {
            $.get("{{ route('academics-fetch-sessions') }}", function(data) {
                if (!data.length) { $('#session-index-tbody').html('<tr><td colspan="7" class="text-center fze main-font">No records found</td></tr>'); return; }
                $('#session-index-tbody').html(data.map((item, i) => `
                    <tr id="session-row-${item.id}">
                        <td class="text-center fze">${i+1}</td>
                        <td class="fze">${item.session_name}</td>
                        <td class="fze">${formatDateForDisplay(item.start_date)}</td>
                        <td class="fze">${formatDateForDisplay(item.end_date)}</td>
                        <td class="fze text-center"><span class="badge ${item.status === 'active' ? 'bg-success' : 'bg-secondary'}">${item.status.charAt(0).toUpperCase() + item.status.slice(1)}</span></td>
                        <td class="fze text-center">
                            <button class="btn btn-sm btn-outline-primary fze me-2 edit-session-btn" type="button"
                                    data-id="${item.id}"
                                    data-name="${item.session_name}"
                                    data-start="${item.start_date}"
                                    data-end="${item.end_date}"
                                    data-status="${item.status}">
                                <i class="bi bi-pencil-square me-1"></i>Edit
                            </button>
                            <div class="form-check form-switch d-inline-block m-0">
                                <input class="form-check-input session-status-toggle" type="checkbox" role="switch" data-id="${item.id}" data-is-current="${item.is_current ? 'true' : 'false'}" ${item.status === 'active' ? 'checked' : ''}>
                            </div>
                        </td>
                        <td class="fze text-center">
                            ${item.is_current
                                ? `<span class="badge text-white fze px-2 py-1" style="background-color:#7a0202;"><i class="bi bi-check-circle-fill me-1"></i>Current</span>`
                                : `<button class="btn btn-sm btn-outline-secondary fze set-current-session-btn" data-id="${item.id}" data-name="${item.session_name}" data-status="${item.status}">
                                       <i class="bi bi-toggle-off me-1"></i>Set Current
                                   </button>`
                            }
                        </td>
                    </tr>`).join(''));
            });
        }

        $(document).on('change', '.session-status-toggle', function() {
            const id = $(this).data('id');
            const toggle = $(this);
            const isCurrentSession = toggle.data('is-current') === true || toggle.data('is-current') === 'true';

            if (!toggle.prop('checked') && isCurrentSession) {
                toggle.prop('checked', true);
                showLiveToast('danger', 'Action Required', 'Please set another session as current before deactivating this one.');
                return;
            }

            $.ajax({
                url: "{{ route('academics-toggle-session-status', ':id') }}".replace(':id', id),
                method: 'PATCH',
                data: { _token: '{{ csrf_token() }}' },
                success: function(response) {
                    if (response.status === 'success') {
                        fetchSessionIndex();
                    }
                },
                error: function(xhr) {
                    toggle.prop('checked', !toggle.prop('checked'));
                    const msg = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'Unable to update session status.';
                    showLiveToast('danger', 'Error', msg);
                }
            });
        });

        // Set Current Session
        $(document).on('click', '.set-current-session-btn', function() {
            const id     = $(this).data('id');
            const name   = $(this).data('name');
            const status = $(this).data('status');
            const btn    = $(this);

            if (status === 'inactive') {
                showLiveToast('danger', 'Invalid Session', 'Inactive sessions cannot be set as current.');
                return;
            }

            btn.prop('disabled', true).html('<i class="bi bi-hourglass-split"></i>');

            $.ajax({
                url: "{{ route('academics-set-current-session', ':id') }}".replace(':id', id),
                method: 'PATCH',
                data: { _token: '{{ csrf_token() }}' },
                success: function(response) {
                    if (response.status === 'success') {
                        // Refresh table so all rows update correctly
                        fetchSessionIndex();
                        showLiveToast('success', 'Current Session', response.message);
                    }
                },
                error: function(xhr) {
                    btn.prop('disabled', false).html('<i class="bi bi-toggle-off me-1"></i>Set Current');
                    const msg = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'Could not update current session.';
                    showLiveToast('danger', 'Error', msg);
                }
            });
        });

        // Load indexes when section is shown
        $(document).on('click', '.nav-academics-timetable',   function() { loadBatchScheduleTable(); });
        $(document).on('click', '.nav-academics-session',   function() { fetchSessionIndex(); });

        // ─── OCCUPIED / SEAT MANAGEMENT ──────────────────────────────────────

        // Department → load courses
$(document).on('change', '#occupied-department', function() {
    const dept = $(this).val();
    const $c = $('#occupied-course');
    $c.html('<option value="">Choose Course</option>');
    $('#occupied-session').html('<option value="">Choose Department & Course First</option>');
    $('#occupied-year').html('<option value="">Select Session First</option>');
    $('#occupied-month').html('<option value="">Select Course & Session First</option>');
    $('.seat-availability-msg').text('');
    if (!dept) return;
    $.ajax({
        url: "{{ route('fetchcourse-by-department') }}",
        method: 'POST',
        data: { _token: '{{ csrf_token() }}', department: dept, all: 1 },
        success: function(r) {
            if (r.status == 200) {
                $.each(r.data, function(_, v) {
                    $c.append(`<option value="${v.academic_course_name}">${v.academic_course_name}</option>`);
                });
            }
}
});
});

// When course changes, load available sessions (filtering out already-configured ones)
$(document).on('change', '#occupied-course', function() {
    const course = $(this).val();
    const $s = $('#occupied-session');
    $s.html('<option value="">Loading sessions...</option>');
    $('#occupied-year').html('<option value="">Select Session First</option>');
    $('#occupied-month').html('<option value="">Select Course & Session First</option>');
    $('.seat-availability-msg').text('');
    if (!course) {
        $s.html('<option value="">Choose Department & Course First</option>');
        return;
    }
    $.get("{{ route('academics-fetch-sessions') }}", { course: course, source: 'occupied' }, function(data) {
        if (!Array.isArray(data) || data.length === 0) {
            $s.html('<option value="">All sessions added for this course</option>');
            return;
        }
        var opts = '<option value="">Choose Session</option>';
        data.forEach(function(s) {
            if (s.status === 'active') {
                opts += '<option value="' + s.session_name + '">' + s.session_name + '</option>';
            }
        });
        if (opts === '<option value="">Choose Session</option>') {
            opts = '<option value="">All sessions added for this course</option>';
        }
        $s.html(opts);
    }).fail(function() {
        $s.html('<option value="">Unable to load sessions</option>');
    });
});

        // Course/session/month change → show live seat availability
        // Populate year dropdown when session changes
$(document).on('change', '#occupied-session', function() {
    const session = $(this).val();
    var yrHtml = '<option value="">Choose Year</option>';
    if (session) {
        var parts = session.split('-');
        // Expand abbreviated years: "2024-25" → "2024", "2025"
        var base = '';
        parts.forEach(function(p) { p = p.trim(); if (/^\d{4}$/.test(p)) { base = p; } });
        parts.forEach(function(p) {
            p = instExpandSessionYear(p, base);
            if (/^\d{4}$/.test(p)) {
                yrHtml += '<option value="' + p + '">' + p + '</option>';
            }
        });
    }
    if (yrHtml === '<option value="">Choose Year</option>') {
        yrHtml = '<option value="">Select Session First</option>';
    }
    $('#occupied-year').html(yrHtml);
    loadOccupiedBatchMonths();
});

// ── Occupied: Session → Load Months from Batch Schedule ──
function loadOccupiedBatchMonths() {
    var department = $('#occupied-department').val();
    var course = $('#occupied-course').val();
    var session = $('#occupied-session').val();
    if (!department || !course || !session) {
        $('#occupied-month').html('<option value="">Select Course & Session First</option>');
        return;
    }
    $('#occupied-month').html('<option value="">Loading months...</option>');
    $.get("{{ route('academics-get-batches') }}", { department: department, course: course, session: session, source: 'occupied' }, function(res) {
        if (res.success && res.batches && res.batches.length > 0) {
            var configured = res.configured_months || [];
            var opts = '<option value="">Select Month</option>';
            $.each(res.batches, function(i, m) {
                // Hide months already configured in occupied for this course+session
                if (configured.indexOf(m) === -1) {
                    opts += '<option value="' + m + '">' + m + '</option>';
                }
            });
            if (opts === '<option value="">Select Month</option>') {
                opts = '<option value="">All months added for this session</option>';
            }
            $('#occupied-month').html(opts);
        } else {
            $('#occupied-month').html('<option value="">No batch months configured</option>');
        }
    }).fail(function() {
        $('#occupied-month').html('<option value="">Error loading months</option>');
    });
}

$(document).on('change', '#occupied-course, #occupied-session, #occupied-month', function() {
            const course   = $('#occupied-course').val();
            const session  = $('#occupied-session').val();
            const month    = $('#occupied-month').val();
            const $msg     = $('.seat-availability-msg');
            if (!course) { $msg.text(''); return; }
            $.get("{{ route('academics-check-seat') }}", { course: course, session: session, month: month }, function(r) {
                if (r.total === null) {
                    $msg.removeClass('text-danger text-success text-warning').addClass('text-muted').text(r.message);
                } else if (r.full) {
                    $msg.removeClass('text-muted text-success text-warning').addClass('text-danger').text('⚠ ' + r.message);
                } else if (r.available <= Math.ceil(r.total * 0.1)) {
                    $msg.removeClass('text-muted text-success text-danger').addClass('text-warning').text('⚡ Only ' + r.available + ' seat(s) left of ' + r.total);
                } else {
                    $msg.removeClass('text-muted text-danger text-warning').addClass('text-success').text('✓ ' + r.available + ' of ' + r.total + ' seat(s) available');
                }
            });
        });

        // Submit occupied form
        $(document).on('submit', '#academics-occupied-form', function(e) {
            e.preventDefault();
            const $result = $('.academics-occupied-form-result');
            $.ajax({
                url: "{{ route('academics-add-occupied') }}",
                method: 'POST',
                data: $(this).serialize(),
                success: function(r) {
                    if (r.status === 'success') {
                        $result.html(`<div class="alert alert-success alert-dismissible fade show fze"><strong>${r.message}</strong><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>`);
                        $('#academics-occupied-form')[0].reset();
                $('#occupied-course').html('<option value="">Choose Department First</option>');
                $('#occupied-year').html('<option value="">Select Session First</option>');
                $('#occupied-month').html('<option value="">Select Course & Session First</option>');
                        $('.seat-availability-msg').text('');
                        loadOccupiedTable();
                        setTimeout(() => $result.find('.alert').alert('close'), 3000);
                    }
                },
                error: function(xhr) {
                    let msg = xhr.responseJSON ? (xhr.responseJSON.message || JSON.stringify(xhr.responseJSON.errors || {})) : 'An error occurred.';
                    $result.html(`<div class="alert alert-danger alert-dismissible fade show fze"><strong>${msg}</strong><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>`);
                }
            });
        });

        // Filter change + refresh button
        $(document).on('change', '#occupied-department-filter, #occupied-session-filter', function() {
            loadOccupiedTable();
        });
        $(document).on('click', '#occupied-refresh-btn', function() {
            loadOccupiedTable();
        });

        // Load occupied table
        function loadOccupiedTable() {
            const dept    = $('#occupied-department-filter').val();
            const session = $('#occupied-session-filter').val();
            $('#occupied-table-body').html('<tr><td colspan="6" class="text-center fze py-3">Loading...</td></tr>');
            $.get("{{ route('academics-fetch-occupied') }}", { department: dept, session: session }, function(r) {
                if (r.status == 200 && r.data.length) {function occupiedCap(str) { return str ? str.charAt(0).toUpperCase() + str.slice(1) : '-'; }
const rows = r.data.map((item, i) => {
    const statusBadge = item.is_full
                            ? '<span class="badge bg-danger fze">Full</span>'
                            : (item.available <= Math.ceil(item.total_seats * 0.1)
                                ? '<span class="badge bg-warning text-dark fze">Almost Full</span>'
                                : '<span class="badge bg-success fze">Available</span>');
                        return `
                            <tr>
                                <td class="text-center fze">${i + 1}</td>            <td class="text-capitalize fze">${occupiedCap(item.department)}</td>
            <td class="text-capitalize fze">${occupiedCap(item.course)}</td>                        <td class="text-capitalize fze">${occupiedCap(item.session)}</td>
                        <td class="text-center fze">${item.year || '-'}</td>
                        <td class="text-capitalize fze">${occupiedCap(item.month)}</td>
                                <td class="text-center fze fw-bold">${item.total_seats}</td>
                                <td class="text-center fze">${item.occupied}</td>
                                <td class="text-center fze fw-bold ${item.is_full ? 'text-danger' : 'text-success'}">${item.available}</td>
                                <td class="text-center">${statusBadge}</td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-primary shadow-none border-0 fze me-1 edit-seat-btn"
                                        data-id="${item.id}" data-seat="${item.total_seats}">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger shadow-none border-0 fze delete-seat-btn"
                                        data-id="${item.id}">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </td>
                            </tr>`;
                    }).join('');
                    $('#occupied-table-body').html(rows);
                } else {
                    $('#occupied-table-body').html('<tr><td colspan="6" class="text-center fze main-font py-3">No seat configurations found.</td></tr>');
                }
            }).fail(function() {
                $('#occupied-table-body').html('<tr><td colspan="6" class="text-center fze text-danger py-3">Failed to load data.</td></tr>');
            });
        }

        // Inline edit seat count
        $(document).on('click', '.edit-seat-btn', function() {
            const id      = $(this).data('id');
            const current = $(this).data('seat');
            const newSeat = prompt('Update total seats (current: ' + current + '):', current);
            if (newSeat === null || newSeat === '') return;
            const val = parseInt(newSeat);
            if (isNaN(val) || val < 1) { alert('Please enter a valid number.'); return; }
            $.ajax({
                url: '/academics/occupied/' + id,
                method: 'POST',
                data: { _token: '{{ csrf_token() }}', _method: 'PATCH', total_seat: val },
                success: function(r) {
                    if (r.status === 'success') loadOccupiedTable();
                },
                error: function() { alert('Failed to update. Please try again.'); }
            });
        });

        // Delete seat record
        $(document).on('click', '.delete-seat-btn', function() {
            if (!confirm('Delete this seat configuration?')) return;
            const id = $(this).data('id');
            $.ajax({
                url: '/academics/occupied/' + id,
                method: 'POST',
                data: { _token: '{{ csrf_token() }}', _method: 'DELETE' },
                success: function(r) {
                    if (r.status === 'success') loadOccupiedTable();
                },
                error: function() { alert('Failed to delete. Please try again.'); }
            });
        });

        // Auto-load on section open
        $(document).on('click', '.nav-academics-occupied', function() { loadOccupiedTable(); });

        // ===================================================================
        // DATESHEET JS
        // ===================================================================

        function dsFormatToMMYYYY(dateStr) {
            if (!dateStr) return '';
            const d = new Date(dateStr);
            if (isNaN(d)) return '';
            return String(d.getMonth() + 1).padStart(2, '0') + '/' + d.getFullYear();
        }
        // Helper to escape HTML for data attributes
        function escapeHtml(str) {
            if (!str) return '';
            return String(str).replace(/&/g, '&amp;').replace(/"/g, '&quot;').replace(/'/g, '&#39;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
        }

        // Download PDF for a grouped datesheet in saved records
        $(document).on('click', '.ds-download-group-btn', function() {
            var btn = $(this);
            var dept = btn.data('department');
            var course = btn.data('course');
            var year = btn.data('year') || '';
            var semester = btn.data('semester') || '';
            var session = btn.data('session');
            var batch = btn.data('batch');
            var examHeld = btn.data('exam-held');
            if (!dept || !course || !session || !examHeld) {
                alert('Incomplete datesheet data.');
                return;
            }
            var params = $.param({
                department: dept, course: course, year: year,
                semester: semester, session: session, batch: batch, exam_held: examHeld
            });
            window.open('{{ route("datesheet-pdf") }}?' + params, '_blank');
        });
function dsFormatDisplay(dateStr) {
            if (!dateStr) return '--';
            const d = new Date(dateStr);
            if (isNaN(d)) return dateStr;
            return d.toLocaleDateString('en-GB', { day: 'numeric', month: 'short', year: 'numeric' });
        }
        function dsFmtTime(t) {
            if (!t) return '—';
            const parts = t.split(':').map(Number);
            const h = parts[0], m = parts[1];
            const ampm = h >= 12 ? 'PM' : 'AM';
            return (h % 12 || 12) + ':' + String(m).padStart(2, '0') + ' ' + ampm;
        }
        function dsFmtDate(d) {
            if (!d) return '—';
            const p = d.substring(0, 10).split('-');
            const months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
            return parseInt(p[2]) + ' ' + (months[parseInt(p[1]) - 1] || '') + ' ' + p[0];
        }
        function dsResetFrom(step) {
            if (step <= 1) $('#ds-course').html('<option value="">Choose Course</option>');
            if (step <= 2) $('#ds-year-sem').html('<option value="">Choose Year / Sem</option>').prop('disabled', true);
            if (step <= 3) {
                $('#ds-batch').html('<option value="">Choose Batch</option>');
                $('#ds-cal-year').html('<option value="">Choose Year</option>').prop('disabled', true);
                $('#ds-exam-held').val('');
            }
            if (step <= 4) { $('#ds-entry-section, #ds-view-section').hide(); $('#ds-filter-msg').html(''); }
        }

        // Step 1 — Department → courses
        $(document).on('change', '#ds-department', function() {
            const dept = $(this).val();
            dsResetFrom(1);
            if (!dept) return;
            $.ajax({
                url: "{{ route('course-fetch') }}", method: 'POST',
                data: { _token: '{{ csrf_token() }}', department: dept },
                success: function(r) {
                    if (r.status === 200 && r.course && r.course.length) {
                        $('#ds-course').prop('disabled', false);
                        $.each(r.course, function(_, c) {
                            $('#ds-course').append($('<option>', { value: c.academic_course_name, text: c.academic_course_name }));
                        });
                    } else {
                        $('#ds-filter-msg').html('<div class="alert alert-info fze py-2 mb-0"><i class="bi bi-info-circle me-2"></i>No courses found for this department.</div>');
                    }
                },
                error: function() { $('#ds-filter-msg').html('<div class="alert alert-danger fze py-2 mb-0"><i class="bi bi-exclamation-circle me-2"></i>Failed to load courses.</div>'); }
            });
        });

        // Step 2 — Course → Year / Semester options
        $(document).on('change', '#ds-course', function() {
            const dept = $('#ds-department').val(), course = $(this).val();
            dsResetFrom(2);
            if (!dept || !course) return;
            $.ajax({
                url: "{{ route('datesheet-year-sems') }}", method: 'POST',
                data: { _token: '{{ csrf_token() }}', department: dept, course: course },
                success: function(r) {
                    if (r.status === 200 && r.options && r.options.length) {
                        $('#ds-year-sem').prop('disabled', false);
                        $.each(r.options, function(_, opt) {
                            $('#ds-year-sem').append($('<option>', {
                                value: opt.label, text: opt.label,
                                'data-year': opt.year || '', 'data-sem': opt.semester || ''
                            }));
                        });

                    } else {
                        $('#ds-filter-msg').html('<div class="alert alert-warning fze py-2 mb-0"><i class="bi bi-exclamation-triangle me-2"></i>No syllabus found for this course. Please add syllabus first.</div>');
                    }
                },
                error: function() { $('#ds-filter-msg').html('<div class="alert alert-danger fze py-2 mb-0"><i class="bi bi-exclamation-circle me-2"></i>Failed to load year/semester options.</div>'); }
            });
        });

        // Step 3 — Year/Sem + Session → Year dropdown + batches
        $(document).on('change', '#ds-year-sem, #ds-session', function() {
            const course = $('#ds-course').val(), session = $('#ds-session').val(), yearSem = $('#ds-year-sem').val();
            dsResetFrom(3);
            if (!course || !session || !yearSem) return;

            // Populate year dropdown from session (e.g., "2025-2026" or "2025-26" → "2025", "2026")
            $('#ds-cal-year').prop('disabled', false);
            const yearParts = session.split('-').filter(Boolean);
            $.each(yearParts, function(_, y) {
                let yr = String(y).trim();
                // Support both full (2026) and abbreviated (26) year formats
                if (/^\d{2}$/.test(yr)) yr = '20' + yr;
                if (/^\d{4}$/.test(yr)) {
                    $('#ds-cal-year').append($('<option>', { value: yr, text: yr }));
                }
            });

            const dept = $('#ds-department').val();
            const sel = $('#ds-year-sem option:selected');
            $.ajax({
                url: "{{ route('academics-get-batches') }}", method: 'GET',
                data: { course: course, session: session, department: dept, year: sel.data('year') || '', semester: sel.data('sem') || '' },
                success: function(r) {
                    if (r.all_used) {
                        $('#ds-batch').prop('disabled', true).html('<option value="">All batch added</option>');
                    } else if (r.success && r.batches && r.batches.length) {
                        $('#ds-batch').prop('disabled', false);
                        $.each(r.batches, function(_, b) { $('#ds-batch').append($('<option>', { value: b, text: b })); });
                    } else {
                        $('#ds-filter-msg').html('<div class="alert alert-info fze py-2 mb-0"><i class="bi bi-info-circle me-2"></i>No batches found. Please configure batches first.</div>');
                    }
                },
                error: function() { $('#ds-filter-msg').html('<div class="alert alert-danger fze py-2 mb-0"><i class="bi bi-exclamation-circle me-2"></i>Failed to load batches.</div>'); }
            });
        });

        // Step 4 — Batch + Year + Exam Held → load subjects
        $(document).on('change', '#ds-batch, #ds-cal-year, #ds-exam-held', function() { dsAutoLoadSubjects(); });

        function dsAutoLoadSubjects() {
            const dept = $('#ds-department').val(), course = $('#ds-course').val(),
                  yearSem = $('#ds-year-sem').val(), session = $('#ds-session').val(),
                  batch = $('#ds-batch').val(), calYear = $('#ds-cal-year').val(), examHeld = $('#ds-exam-held').val();
            if (!dept || !course || !yearSem || !session || !batch || !calYear || !examHeld) { $('#ds-entry-section, #ds-view-section').hide(); return; }
            const sel = $('#ds-year-sem option:selected');
            dsLoadSubjects(dept, course, sel.data('year') || '', sel.data('sem') || '', session, batch, calYear, examHeld);
        }

        function dsLoadSubjects(dept, course, year, semester, session, batch, calYear, examHeld) {
            $('#ds-filter-msg').html('<div class="alert alert-info fze py-2 mb-0"><i class="bi bi-hourglass-split me-2"></i>Loading subjects...</div>');
            $('#ds-entry-section, #ds-view-section').hide();
            const sp = { _token: '{{ csrf_token() }}', department: dept, course: course };
            if (year)     sp.year     = year;
            if (semester) sp.semester = semester;
            $.ajax({
                url: "{{ route('datesheet-subjects') }}", method: 'POST', data: sp,
                success: function(r) {
                    $('#ds-filter-msg').html('');
                    if (r.status !== 200 || !r.subjects || !r.subjects.length) {
                        $('#ds-filter-msg').html('<div class="alert alert-warning fze py-2 mb-0"><i class="bi bi-exclamation-triangle me-2"></i>No subjects found for this year/semester.</div>');
                        return;
                    }
                    const fp = { department: dept, course: course, session: session, exam_held: dsFormatToMMYYYY(examHeld) };
                    if (year)     fp.year     = year;
                    if (semester) fp.semester = semester;
                    if (calYear)  fp.cal_year = calYear;
                    if (batch)    fp.batch    = batch;
                    $.get("{{ route('datesheet-fetch') }}", fp, function(saved) {
                        const sm = {};
                        if (saved.status === 200 && saved.datesheet) saved.datesheet.forEach(function(row) { sm[row.subject_name] = row; });
                        dsBuildEntryTable(r.subjects, sm, dept, course, year, semester, session, batch, calYear, examHeld);
                    }).fail(function() { dsBuildEntryTable(r.subjects, {}, dept, course, year, semester, session, batch, calYear, examHeld); });
                },
                error: function() { $('#ds-filter-msg').html('<div class="alert alert-danger fze py-2 mb-0"><i class="bi bi-exclamation-circle me-2"></i>Failed to load subjects.</div>'); }
            });
        }

        function dsBuildEntryTable(subjects, savedMap, dept, course, year, semester, session, batch, calYear, examHeld) {
            const ysLabel = $('#ds-year-sem option:selected').text();
            $('#ds-entry-label').text(dept + ' › ' + course + ' › ' + ysLabel + ' › ' + session + ' › ' + batch + ' › ' + calYear + ' › ' + dsFormatDisplay(examHeld));
            const tbody = document.getElementById('ds-entry-tbody');
            tbody.innerHTML = '';
            subjects.forEach(function(sub, i) {
                const saved = savedMap[sub.subject_name] || {};
                const ys    = [sub.year, sub.semester ? 'Sem ' + sub.semester : ''].filter(Boolean).join(' / ') || 'Final';
                let dateVal = '';
                if (saved.exam_date) {
                    if (/^\d{4}-\d{2}-\d{2}$/.test(saved.exam_date)) dateVal = saved.exam_date;
                    else if (/^\d{2}\/\d{2}\/\d{4}$/.test(saved.exam_date)) { const p = saved.exam_date.split('/'); dateVal = p[2]+'-'+p[1]+'-'+p[0]; }
                }
                const startVal = saved.start_time ? saved.start_time.substring(0,5) : '';
                const endVal   = saved.end_time   ? saved.end_time.substring(0,5)   : '';
                const row = document.createElement('tr');
                row.innerHTML =
                    '<td class="text-center fze py-2 align-middle">' + (i+1) + '</td>' +
                    '<td class="fze py-2 align-middle fw-semibold text-capitalize">' + sub.subject_name + '<input type="hidden" class="ds-subject-name" value="' + sub.subject_name + '"><input type="hidden" class="ds-subject-code" value="' + (sub.subject_code || '') + '"></td>' +
                    '<td class="text-center fze py-2 align-middle"><span class="badge rounded-pill fze" style="background-color:#ffcbc8;color:#7a0202;">' + ys + '</span></td>' +
                    '<td class="fze py-2"><input type="date" class="form-control form-control-sm ds-exam-date shadow-none fze main-font"></td>' +
                    '<td class="fze py-2"><input type="time" class="form-control form-control-sm ds-start-time shadow-none fze main-font"></td>' +
                    '<td class="fze py-2"><input type="time" class="form-control form-control-sm ds-end-time shadow-none fze main-font"></td>' +
                    '<td class="text-center fze py-2 align-middle fw-semibold ds-calc-hours"><span class="ds-calc-hours-text">—</span><input type="hidden" class="ds-max-hours" value=""></td>';
                if (dateVal)  row.querySelector('.ds-exam-date').value  = dateVal;
                if (startVal) row.querySelector('.ds-start-time').value = startVal;
                if (endVal)   row.querySelector('.ds-end-time').value   = endVal;
                // Attach direct event listeners for max hours calculation
                row.querySelector('.ds-start-time').addEventListener('input', function() { dsCalcMaxHours(row); });
                row.querySelector('.ds-end-time').addEventListener('input', function() { dsCalcMaxHours(row); });
                // Trigger hours calc on load
                if (startVal && endVal) {
                    dsCalcMaxHours(row);
                }
                tbody.appendChild(row);
            });
            $('#ds-entry-section').show();
            document.getElementById('ds-entry-section').scrollIntoView({ behavior: 'smooth' });
        }

        // Calculate max hours from start/end time inputs (direct DOM version)
        function dsCalcMaxHours(row) {
            var startInput = row.querySelector('.ds-start-time');
            var endInput = row.querySelector('.ds-end-time');
            var hoursText = row.querySelector('.ds-calc-hours-text');
            var hoursInput = row.querySelector('.ds-max-hours');
            if (startInput && endInput && startInput.value && endInput.value) {
                var sp = startInput.value.split(':');
                var ep = endInput.value.split(':');
                var diff = ((parseInt(ep[0],10)||0)*60 + (parseInt(ep[1],10)||0)) - ((parseInt(sp[0],10)||0)*60 + (parseInt(sp[1],10)||0));
                if (diff >= 0) {
                    var hrs = (diff / 60).toFixed(1);
                    if (hoursText) hoursText.textContent = hrs + ' hrs';
                    if (hoursInput) hoursInput.value = hrs;
                } else {
                    if (hoursText) hoursText.textContent = '—';
                    if (hoursInput) hoursInput.value = '';
                }
            } else {
                if (hoursText) hoursText.textContent = '—';
                if (hoursInput) hoursInput.value = '';
            }
        }

        // Save Datesheet
        $(document).on('click', '#ds-save-btn', function() {
            const dept = $('#ds-department').val(), course = $('#ds-course').val(),
                  yearSem = $('#ds-year-sem').val(), session = $('#ds-session').val(),
                  batch = $('#ds-batch').val(), calYear = $('#ds-cal-year').val(), examHeld = $('#ds-exam-held').val();
            const sel = $('#ds-year-sem option:selected');
            const year = sel.data('year') || '', semester = sel.data('sem') || '';

            if (!dept || !course || !yearSem || !session || !batch || !calYear || !examHeld) {
                $('#ds-save-msg').html('<div class="alert alert-warning fze py-2 mb-0"><i class="bi bi-exclamation-triangle me-2"></i>Please fill all filter fields.</div>');
                return;
            }
            const subjects = [];
            let valid = true;
            $('#ds-entry-tbody tr').each(function() {
                const date = $(this).find('.ds-exam-date').val(), start = $(this).find('.ds-start-time').val(),
                      end  = $(this).find('.ds-end-time').val();
                if (!date || !start || !end) {
                    valid = false; $(this).css('background-color', '#ffe0e0');
                } else {
                    $(this).css('background-color', '');
                    subjects.push({
                        subject_name: $(this).find('.ds-subject-name').val(),
                        subject_code: $(this).find('.ds-subject-code').val(),
                        exam_date: date,
                        start_time: start,
                        end_time: end,
                        max_hours: $(this).find('.ds-max-hours').val()
                    });
                }
            });
            if (!valid) { $('#ds-save-msg').html('<div class="alert alert-danger fze py-2 mb-0"><i class="bi bi-exclamation-circle me-2"></i>All fields are required. Incomplete rows are highlighted.</div>'); return; }
            if (!subjects.length) { $('#ds-save-msg').html('<div class="alert alert-warning fze py-2 mb-0"><i class="bi bi-exclamation-triangle me-2"></i>No subjects to save.</div>'); return; }

            const btn = $(this);
            btn.prop('disabled', true).html('<i class="bi bi-hourglass-split me-1"></i>Saving...');
            $('#ds-save-msg').html('');
            $.ajax({
                url: "{{ route('datesheet-save') }}", method: 'POST', contentType: 'application/json',
                data: JSON.stringify({ _token: '{{ csrf_token() }}', department: dept, course: course,
                    year: year, semester: semester, session: session, batch: batch,
                    cal_year: calYear, exam_held: dsFormatToMMYYYY(examHeld), subjects: subjects }),
                success: function(r) {
                    btn.prop('disabled', false).html('<i class="bi bi-save me-1"></i>Save Datesheet');
                    if (r.status === 200) {
                        $('#ds-save-msg').html('<div class="alert alert-success fze py-2 mb-0"><i class="bi bi-check-circle me-2"></i>' + (r.message || 'Saved successfully!') + '</div>');
                        setTimeout(function() { $('#ds-save-msg').html(''); }, 3500);
                        // Reset ALL filter dropdowns and entry form for next entry
                        $('#ds-entry-tbody').empty();
                        $('#ds-entry-section').hide();
                        $('#ds-filter-msg').html('');
                        $('#ds-department').val('');
                        $('#ds-course').html('<option value="">Choose Course</option>').prop('disabled', true);
                        $('#ds-session').val('');
                        $('#ds-year-sem').html('<option value="">Choose Year / Sem</option>').prop('disabled', true);
                        $('#ds-batch').html('<option value="">Choose Batch</option>').prop('disabled', true);
                        $('#ds-cal-year').html('<option value="">Choose Year</option>').prop('disabled', true);
                        $('#ds-exam-held').val('');
                        dsLoadAllRecords();
                    }
                },
                error: function(xhr) {
                    btn.prop('disabled', false).html('<i class="bi bi-save me-1"></i>Save Datesheet');
                    const msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Save failed.';
                    $('#ds-save-msg').html('<div class="alert alert-danger fze py-2 mb-0"><i class="bi bi-exclamation-circle me-2"></i>' + msg + '</div>');
                }
            });
        });

        // ===================================================================

        // DATESHEET JS - Auto-load all records
        // ===================================================================

        // Auto-load all saved datesheets when Datesheet section opens
        function dsLoadAllRecords() {
            $.get("{{ route('datesheet-fetch') }}", { all: true }, function(r) {
                if (r.status !== 200 || !r.datesheet || !r.datesheet.length) {
                    $('#ds-saved-tbody').html('<tr><td colspan="13" class="text-center fze text-muted py-3">No saved datesheets.</td></tr>');
                    return;
                }
                // Group records by unique datesheet combination
                let groups = {};
                r.datesheet.forEach(function(row) {
                    var key = row.department + '|' + row.course + '|' + row.session + '|' + (row.batch || '') + '|' + row.exam_held + '|' + (row.year || '') + '|' + (row.semester || '');
                    if (!groups[key]) {
                        groups[key] = { dept: row.department, course: row.course, session: row.session, batch: row.batch, exam_held: row.exam_held, year: row.year, semester: row.semester, items: [] };
                    }
                    groups[key].items.push(row);
                });
                let rows = '';
                var globalIndex = 0;
                Object.keys(groups).forEach(function(key) {
                    var g = groups[key];
                    globalIndex++;
                    var yearSem = (g.year ? g.year : '') + (g.semester ? ' - Sem ' + g.semester : '');
                    if (!yearSem) yearSem = 'Final';
                    var subjectCount = g.items.length;
                    // Calculate exam date range
                    var dates = g.items.map(function(item) { return item.exam_date; }).filter(Boolean).sort();
                    var dateRange = dates.length > 0 ? dsFmtDate(dates[0]) + (dates.length > 1 ? ' — ' + dsFmtDate(dates[dates.length-1]) : '') : '—';
                    var downloadBtn = '<button class="btn btn-sm shadow-none fze me-1 ds-download-group-btn" style="background-color:#F59B29;color:white;" title="Download Datesheet PDF" data-department="' + escapeHtml(g.dept) + '" data-course="' + escapeHtml(g.course) + '" data-session="' + escapeHtml(g.session) + '" data-batch="' + escapeHtml(g.batch || '') + '" data-exam-held="' + escapeHtml(g.exam_held) + '" data-year="' + (g.year || '') + '" data-semester="' + (g.semester || '') + '"><i class="bi bi-download"></i></button>';
                    var deleteAllBtn = '<button class="btn btn-sm btn-danger shadow-none fze ds-delete-group-btn" title="Delete All" data-key="' + escapeHtml(key) + '"><i class="bi bi-trash"></i></button>';
                    rows += '<tr>' +
                        '<td class="fze main-font text-center">' + globalIndex + '</td>' +
                        '<td class="fze main-font">' + escapeHtml(g.dept) + '</td>' +
                        '<td class="fze main-font">' + escapeHtml(g.course) + '</td>' +
                        '<td class="fze main-font">' + yearSem + '</td>' +
                        '<td class="fze main-font">' + escapeHtml(g.session) + '</td>' +
                        '<td class="fze main-font">' + escapeHtml(g.batch || '—') + '</td>' +
                        '<td class="fze main-font text-center">' + escapeHtml(g.exam_held) + '</td>' +
                        '<td class="fze main-font text-center fw-bold">' + subjectCount + ' subjects</td>' +
                        '<td class="fze main-font text-center" colspan="2">' + dateRange + '</td>' +
                        '<td class="text-center" style="white-space:nowrap;">' +
                            downloadBtn + deleteAllBtn +
                        '</td></tr>';
                    }); // end Object.keys forEach
                    $('#ds-saved-tbody').html(rows);
            }).fail(function() {
                $('#ds-saved-tbody').html('<tr><td colspan="13" class="text-center fze text-danger py-3">Failed to load datesheets.</td></tr>');
            });
        }

        $(document).on('click', '.nav-academics-datesheet', function() {
            $('#ds-view-section').hide();
            $('#ds-filter-msg').html('<div class="alert alert-info fze py-2 mb-0"><i class="bi bi-info-circle me-2"></i>Select a department to begin.</div>');
            // Load all saved datesheets when the section opens
            dsLoadAllRecords();
        });

        // Edit Datesheet Modal
        $(document).on('click', '.ds-edit-btn', function() {
            const id = $(this).data('id'), subject = $(this).data('subject'),
                  examHeld = $(this).data('exam-held'), date = $(this).data('date'),
                  start = $(this).data('start'), end = $(this).data('end');
            $('#ds-edit-id').val(id);
            $('#ds-edit-subject').val(subject);
            $('#ds-edit-exam-held').val(examHeld);
            $('#ds-edit-exam-date').val(date);
            $('#ds-edit-start-time').val(start);
            $('#ds-edit-end-time').val(end);
            const modal = new bootstrap.Modal(document.getElementById('edit-datesheet-modal'));
            modal.show();
        });

        $('#edit-datesheet-form').on('submit', function(e) {
            e.preventDefault();
            const id = $('#ds-edit-id').val(),
                  dept = $('#ds-department').val(), course = $('#ds-course').val(),
                  session = $('#ds-session').val(), batch = $('#eh-batch').val(),
                  examHeld = $('#ds-exam-held').val();

            const btn = $(this).find('button[type="submit"]');
            btn.prop('disabled', true).html('<i class="bi bi-hourglass-split me-1"></i>Updating...');

            $.ajax({
                url: "{{ route('datesheet-save') }}", method: 'POST', contentType: 'application/json',
                data: JSON.stringify({ _token: '{{ csrf_token() }}', id: id,
                    department: dept, course: course, session: session, batch: batch,
                    exam_held: examHeld, subjects: [{
                        subject_name: $('#ds-edit-subject').val(),
                        exam_date: $('#ds-edit-exam-date').val(),
                        start_time: $('#ds-edit-start-time').val(),
                        end_time: $('#ds-edit-end-time').val()
                    }] }),
                success: function(r) {
                    btn.prop('disabled', false).html('<i class="bi bi-check-lg me-1"></i>Update');
                    if (r.status === 200) {
                        const modal = bootstrap.Modal.getInstance(document.getElementById('edit-datesheet-modal'));
                        modal.hide();
                        $('#ds-save-msg').html('<div class="alert alert-success fze py-2 mb-0"><i class="bi bi-check-circle me-2"></i>Updated successfully!</div>');
                        setTimeout(function() { $('#ds-save-msg').html(''); }, 3000);
                        dsLoadAllRecords();
                    }
                },
                error: function(xhr) {
                    btn.prop('disabled', false).html('<i class="bi bi-check-lg me-1"></i>Update');
                    const msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Update failed.';
                    alert(msg);
                }
            });
        });

        // Delete a datesheet row
        $(document).on('click', '.ds-delete-btn', function() {
            if (!confirm('Delete this entry?')) return;
            const id = $(this).data('id'), btn = $(this);
            btn.prop('disabled', true);
            $.ajax({
                url: "{{ route('datesheet-delete-row') }}", method: 'DELETE',
                data: { _token: '{{ csrf_token() }}', id: id },
                success: function(r) {
                    if (r.status === 200) {
                        dsLoadAllRecords();
                    }
                },
                error: function() { btn.prop('disabled', false); alert('Delete failed.'); }
            });
        });

        // Delete all datesheets in a group
        $(document).on('click', '.ds-delete-group-btn', function() {
            if (!confirm('Delete this entire datesheet group (all subjects)?')) return;
            const key = $(this).data('key'), btn = $(this);
            btn.prop('disabled', true);
            $.ajax({
                url: "{{ route('datesheet-delete-group') }}", method: 'DELETE',
                data: { _token: '{{ csrf_token() }}', key: key },
                success: function(r) {
                    if (r.status === 200) {
                        dsLoadAllRecords();
                    } else {
                        alert(r.message || 'Delete failed.');
                    }
                },
                error: function() { btn.prop('disabled', false); alert('Delete failed.'); }
            });
        });

        // ===================================================================
        // EXAM HELD JS
        // ===================================================================

        function ehFormatToMMYYYY(dateStr) {
            if (!dateStr) return '';
            const d = new Date(dateStr);
            if (isNaN(d)) return '';
            return String(d.getMonth() + 1).padStart(2, '0') + '/' + d.getFullYear();
        }

        function ehFormatDisplay(dateStr) {
            if (!dateStr) return '--';
            const d = new Date(dateStr);
            if (isNaN(d)) return dateStr;
            return d.toLocaleDateString('en-GB', { day: 'numeric', month: 'short', year: 'numeric' });
        }

        function ehResetFrom(step) {
            if (step <= 1) $('#eh-course').html('<option value="">Choose Course</option>');
            if (step <= 2) $('#eh-year-sem').html('<option value="">Choose Year / Sem</option>').prop('disabled', true);
            if (step <= 3) { $('#eh-batch').html('<option value="">Choose Batch</option>'); $('#eh-exam-held').val(''); }
            if (step <= 4) { $('#eh-entry-section').hide(); $('#eh-filter-msg').html(''); }
        }

        $(document).on('click', '.nav-academics-exam-held', function() { ehLoadAllRecords(); });

        $(document).on('change', '#eh-department', function() {
            const dept = $(this).val();
            ehResetFrom(1);
            if (!dept) return;
            $.ajax({
                url: "{{ route('course-fetch') }}", method: 'POST',
                data: { _token: '{{ csrf_token() }}', department: dept },
                success: function(r) {
                    if (r.status === 200 && r.course && r.course.length) {
                        $.each(r.course, function(_, c) {
                            $('#eh-course').append($('<option>', { value: c.academic_course_name, text: c.academic_course_name }));
                        });
                    } else {
                        $('#eh-filter-msg').html('<div class="alert alert-info fze py-2 mb-0"><i class="bi bi-info-circle me-2"></i>No courses found for this department.</div>');
                    }
                },
                error: function() { $('#eh-filter-msg').html('<div class="alert alert-danger fze py-2 mb-0"><i class="bi bi-exclamation-circle me-2"></i>Failed to load courses.</div>'); }
            });
        });

        $(document).on('change', '#eh-course', function() {
            const dept = $('#eh-department').val(), course = $(this).val();
            ehResetFrom(2);
            if (!dept || !course) return;
            $.ajax({
                url: "{{ route('exam-held-year-sems') }}", method: 'POST',
                data: { _token: '{{ csrf_token() }}', department: dept, course: course },
                success: function(r) {
                    if (r.status === 200 && r.options && r.options.length) {
                        $('#eh-year-sem').prop('disabled', false);
                        $.each(r.options, function(_, opt) {
                            $('#eh-year-sem').append($('<option>', {
                                value: opt.label, text: opt.label,
                                'data-year': opt.year || '', 'data-sem': opt.semester || ''
                            }));
                        });
                    } else {
                        $('#eh-filter-msg').html('<div class="alert alert-warning fze py-2 mb-0"><i class="bi bi-exclamation-triangle me-2"></i>No syllabus found for this course. Please add syllabus first.</div>');
                    }
                },
                error: function() { $('#eh-filter-msg').html('<div class="alert alert-danger fze py-2 mb-0"><i class="bi bi-exclamation-circle me-2"></i>Failed to load year/semester options.</div>'); }
            });
        });

        $(document).on('change', '#eh-year-sem, #eh-session', function() {
            const course = $('#eh-course').val(), session = $('#eh-session').val(), yearSem = $('#eh-year-sem').val();
            ehResetFrom(3);
            if (!course || !session || !yearSem) return;
            $.ajax({
                url: "{{ route('academics-get-batches') }}", method: 'GET',
                data: { course: course, session: session },
                success: function(r) {
                    if (r.success && r.batches && r.batches.length) {
                        // Hide months that already have an exam held record for this course+session
                        // (compare trimmed + case-insensitive so formatting drift doesn't leak an added month)
                        var recorded = (r.exam_held_months || []).map(function(m) { return String(m).trim().toLowerCase(); });
                        var available = 0;
                        $.each(r.batches, function(_, b) {
                            if (recorded.indexOf(String(b).trim().toLowerCase()) === -1) {
                                $('#eh-batch').append($('<option>', { value: b, text: b }));
                                available++;
                            }
                        });
                        if (available === 0) {
                            $('#eh-batch').html('<option value="">Choose Batch</option>');
                            $('#eh-filter-msg').html('<div class="alert alert-success fze py-2 mb-0"><i class="bi bi-check-circle me-2"></i>All months added for this course &amp; session.</div>');
                        }
                    } else {
                        $('#eh-filter-msg').html('<div class="alert alert-info fze py-2 mb-0"><i class="bi bi-info-circle me-2"></i>No batches found. Please configure batches first.</div>');
                    }
                },
                error: function() { $('#eh-filter-msg').html('<div class="alert alert-danger fze py-2 mb-0"><i class="bi bi-exclamation-circle me-2"></i>Failed to load batches.</div>'); }
            });
        });

        $(document).on('change', '#eh-batch, #eh-exam-held', function() {
            const dept = $('#eh-department').val(), course = $('#eh-course').val(),
                  yearSem = $('#eh-year-sem').val(), session = $('#eh-session').val(),
                  batch = $('#eh-batch').val(), examHeld = $('#eh-exam-held').val();
            if (!dept || !course || !yearSem || !session || !batch || !examHeld) { $('#eh-save-msg').html(''); return; }
            // No hide/show logic - save button always visible
        });

        function ehLoadAllRecords() {
            $.get("{{ route('exam-held-fetch') }}", { all: true }, function(r) {
                if (r.status !== 200 || !r.records || !r.records.length) {
                    $('#eh-saved-tbody').html('<tr><td colspan="6" class="text-center fze text-muted py-3">No saved records.</td></tr>');
                    return;
                }
                let rows = '';
                r.records.forEach(function(row, i) {
                    var yearSem = '';
                    if (row.year || row.semester) {
                        yearSem = (row.year || '') + (row.semester ? ' - Sem ' + row.semester : '');
                    } else {
                        yearSem = 'Final';
                    }
                    rows += '<tr>' +
                        '<td class="fze main-font text-center">' + (i+1) + '</td>' +
                        '<td class="fze main-font">' + row.department + '</td>' +
                        '<td class="fze main-font">' + row.course + '</td>' +
                        '<td class="fze main-font">' + yearSem + '</td>' +
                        '<td class="fze main-font">' + row.session + '</td>' +
                        '<td class="fze main-font">' + (row.batch || '—') + '</td>' +
                        '<td class="fze main-font text-center">' + row.exam_held + '</td>' +
                        '<td class="fze main-font text-center">' + ehFormatDisplay(row.date_of_publication) + '</td>' +
                        '<td class="fze main-font text-center">' + ehFormatDisplay(row.date_of_issue) + '</td>' +
                        '<td class="text-center" style="white-space:nowrap;">' +
                            '<button class="btn btn-sm btn-primary shadow-none fze me-1 eh-edit-btn" data-id="' + row.id + '" data-exam-held="' + row.exam_held + '" data-pub="' + (row.date_of_publication || '') + '" data-issue="' + (row.date_of_issue || '') + '" title="Edit"><i class="bi bi-pencil"></i></button>' +
                            '<button class="btn btn-sm btn-danger shadow-none fze eh-delete-btn" data-id="' + row.id + '" title="Delete"><i class="bi bi-trash"></i></button>' +
                        '</td></tr>';
                });
                $('#eh-saved-tbody').html(rows);
            }).fail(function() {
                $('#eh-saved-tbody').html('<tr><td colspan="6" class="text-center fze text-danger py-3">Failed to load records.</td></tr>');
            });
        }

        $(document).on('click', '#eh-save-btn', function() {
            const dept = $('#eh-department').val(), course = $('#eh-course').val(),
                  yearSem = $('#eh-year-sem').val(), session = $('#eh-session').val(),
                  batch = $('#eh-batch').val(), examHeld = $('#eh-exam-held').val();
            const sel = $('#eh-year-sem option:selected');
            const year = sel.data('year') || '', semester = sel.data('sem') || '';

            if (!dept || !course || !yearSem || !session || !batch || !examHeld) {
                $('#eh-save-msg').html('<div class="alert alert-warning fze py-2 mb-0"><i class="bi bi-exclamation-triangle me-2"></i>Please fill all filter fields.</div>');
                return;
            }

            const btn = $(this);
            btn.prop('disabled', true).html('<i class="bi bi-hourglass-split me-1"></i>Saving...');
            $('#eh-save-msg').html('');
            $.ajax({
                url: "{{ route('exam-held-save') }}", method: 'POST', contentType: 'application/json',
                data: JSON.stringify({ _token: '{{ csrf_token() }}', department: dept, course: course,
                    year: year, semester: semester, session: session, batch: batch,
                    exam_held: ehFormatToMMYYYY(examHeld), 
                    date_of_publication: $('#eh-date-publication').val(),
                    date_of_issue: $('#eh-date-issue').val() }),
                success: function(r) {
                    btn.prop('disabled', false).html('<i class="bi bi-save me-1"></i>Save Exam Held');
                    if (r.status === 200) {
                        $('#eh-save-msg').html('<div class="alert alert-success fze py-2 mb-0"><i class="bi bi-check-circle me-2"></i>' + (r.message || 'Saved successfully!') + '</div>');
                        setTimeout(function() { $('#eh-save-msg').html(''); }, 3000);
                        // Reload all records
                        ehLoadAllRecords();
                        // Clear input fields
                        $('#eh-date-publication, #eh-date-issue').val('');
                    }
                },
                error: function(xhr) {
                    btn.prop('disabled', false).html('<i class="bi bi-save me-1"></i>Save Exam Held');
                    const msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Save failed.';
                    $('#eh-save-msg').html('<div class="alert alert-danger fze py-2 mb-0"><i class="bi bi-exclamation-circle me-2"></i>' + msg + '</div>');
                }
            });
        });

        // Edit Exam Held Modal
        $(document).on('click', '.eh-edit-btn', function() {
            const id = $(this).data('id'), examHeld = $(this).data('exam-held'),
                  pub = $(this).data('pub'), issue = $(this).data('issue');
            $('#eh-edit-id').val(id);
            $('#eh-edit-exam-held').val(examHeld);
            $('#eh-edit-date-publication').val(pub);
            $('#eh-edit-date-issue').val(issue);
            const modal = new bootstrap.Modal(document.getElementById('edit-exam-held-modal'));
            modal.show();
        });

        $('#edit-exam-held-form').on('submit', function(e) {
            e.preventDefault();
            const id = $('#eh-edit-id').val(),
                  dept = $('#eh-department').val(), course = $('#eh-course').val(),
                  session = $('#eh-session').val(), batch = $('#eh-batch').val(),
                  examHeld = $('#eh-exam-held').val();
            
            const btn = $(this).find('button[type="submit"]');
            btn.prop('disabled', true).html('<i class="bi bi-hourglass-split me-1"></i>Updating...');
            
            $.ajax({
                url: "{{ route('exam-held-save') }}", method: 'POST', contentType: 'application/json',
                data: JSON.stringify({ _token: '{{ csrf_token() }}', id: id,
                    session: session, batch: batch,
                    exam_held: examHeld,
                    date_of_publication: $('#eh-edit-date-publication').val(),
                    date_of_issue: $('#eh-edit-date-issue').val() }),
                success: function(r) {
                    btn.prop('disabled', false).html('<i class="bi bi-check-lg me-1"></i>Update');
                    if (r.status === 200) {
                        const modal = bootstrap.Modal.getInstance(document.getElementById('edit-exam-held-modal'));
                        modal.hide();
                        $('#eh-save-msg').html('<div class="alert alert-success fze py-2 mb-0"><i class="bi bi-check-circle me-2"></i>Updated successfully!</div>');
                        setTimeout(function() { $('#eh-save-msg').html(''); }, 3000);
                        ehLoadAllRecords(); // Reload all records
                    }
                },
                error: function(xhr) {
                    btn.prop('disabled', false).html('<i class="bi bi-check-lg me-1"></i>Update');
                    const msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Update failed.';
                    alert(msg);
                }
            });
        });

        $(document).on('click', '#eh-view-saved-btn', function() {
            const dept = $('#eh-department').val(), course = $('#eh-course').val(),
                  session = $('#eh-session').val(), examHeld = $('#eh-exam-held').val();
            const sel = $('#eh-year-sem option:selected');
            $('#eh-view-label').text(dept + ' › ' + course + ' › ' + sel.text() + ' › ' + session + ' › ' + ehFormatDisplay(examHeld));
            const fp = { department: dept, course: course, session: session };
            $.get("{{ route('exam-held-fetch') }}", fp, function(r) {
                if (r.status !== 200 || !r.records || !r.records.length) {
                    $('#eh-view-tbody').html('<tr><td colspan="6" class="text-center fze text-muted py-4">No saved records found.</td></tr>');
                    $('#eh-view-section').show(); return;
                }
                let rows = '';
                r.records.forEach(function(row, i) {
                    rows += '<tr style="vertical-align:middle;">' +
                        '<td class="fze main-font text-center">' + (i+1) + '</td>' +
                        '<td class="fze main-font">' + row.department + '</td>' +
                        '<td class="fze main-font">' + row.course + '</td>' +
                        '<td class="fze main-font">' + (row.year || '') + ' / ' + (row.semester || '') + '</td>' +
                        '<td class="fze main-font">' + row.session + '</td>' +
                        '<td class="fze main-font">' + (row.batch || '—') + '</td>' +
                        '<td class="fze main-font text-center">' + row.exam_held + '</td>' +
                        '<td class="fze main-font text-center">' + ehFormatDisplay(row.date_of_publication) + '</td>' +
                        '<td class="fze main-font text-center">' + ehFormatDisplay(row.date_of_issue) + '</td>' +
                        '<td class="text-center"><button class="btn btn-sm web-btn-2 fze eh-delete-row-btn" data-id="' + row.id + '" title="Delete"><i class="bi bi-trash"></i></button></td></tr>';
                });
                $('#eh-view-tbody').html(rows);
                $('#eh-view-section').show();
                document.getElementById('eh-view-section').scrollIntoView({ behavior: 'smooth' });
            }).fail(function() {
                $('#eh-view-tbody').html('<tr><td colspan="6" class="text-center fze text-danger py-4">Failed to load records.</td></tr>');
                $('#eh-view-section').show();
            });
        });

        $(document).on('click', '.eh-delete-btn', function() {
            if (!confirm('Delete this entry?')) return;
            const id = $(this).data('id'), btn = $(this);
            btn.prop('disabled', true);
            $.ajax({
                url: "{{ route('exam-held-delete-row') }}", method: 'DELETE',
                data: { _token: '{{ csrf_token() }}', id: id },
                success: function(r) { 
                    if (r.status === 200) { 
                        btn.closest('tr').fadeOut(300, function() { $(this).remove(); });
                        ehLoadAllRecords(); // Reload all records
                    } 
                },
                error: function() { btn.prop('disabled', false); alert('Delete failed.'); }
            });
        });

        $(this).on('click', '.approve-institute-old-students', function() {
            let enroll = $(this).data('enrollmentno');
            $.post({
                url: "{{ route('approve-centre-old-student') }}",
                data: { enroll: enroll, _token: '{{ csrf_token() }}' },
                success: function(response) {
                    if (response.status == 200) {
                        $(document).find('.view-result-old-students-from-centre').html(`
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <strong>${response.message}</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        `);
                    }
                }
            });
        });

        $(this).on('click', '.reject-institute-old-students', function() {
            let id = $(this).data('id');
            $(document).find('#student-institute-old-id').val(id);
        });

        $('#reject-institute-old-studentmodal .save-institute-old-reject-reason').on('click', function() {
            const val = $('#reject-institute-old-studentmodal #reject-institute-old-studentreason').val();
            const id = $('#reject-institute-old-studentmodal #student-institute-old-id').val();
            $.ajax({
                url: "{{ route('reject-institute-admission') }}",
                method: "POST",
                data: { id: id, val: val, _token: '{{ csrf_token() }}' },
                success: function(response) {
                    if (response.status === 200) {
                        $('.show-result-institute-old-application').html(`
                            <div class="alert alert-success fze alert-dismissible fade show" role="alert">
                                <strong>${response.message}</strong>
                                <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        `);
                    }
                },
                error: function(xhr) {
                    try {
                        let response = JSON.parse(xhr.responseText);
                        $('.show-result-institute-old-application').html(`
                            <div class="alert alert-danger fze alert-dismissible fade show" role="alert">
                                <strong>${response.message ?? response.error}</strong>
                                <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        `);
                    } catch (e) {
                        $('.show-result-institute-old-application').html(`
                            <div class="alert alert-danger fze alert-dismissible fade show" role="alert">
                                <strong>Unexpected error occurred</strong>
                                <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        `);
                    }
                }
            });
        });

        // ─── Wallet JS ──────────────────────────────────────────
        function loadWalletOverview() {
            $.ajax({
                url: "{{ route('admin-wallet-index') }}",
                method: 'GET',
                success: function(data) {
                    if (data.status === 200) {
                        var html = '<table class="table table-bordered table-hover table-striped"><thead><tr><th class="fze main-font text-capitalize">#</th><th class="fze main-font text-capitalize text-center">institute</th><th class="fze main-font text-capitalize text-center">balance</th><th class="fze main-font text-capitalize text-center">total credited</th><th class="fze main-font text-capitalize text-center">total debited</th><th class="fze main-font text-capitalize text-center">pending requests</th><th class="fze main-font text-capitalize text-center">actions</th></tr></thead><tbody>';
                        data.institutes.forEach(function(inst, i) {
                            var safeName = inst.institute_name.replace(/'/g, "\\'");
                            html += '<tr><th class="fze main-font">' + (i + 1) + '</th><td class="fze main-font text-center text-capitalize">' + inst.institute_name + '</td><td class="fze main-font text-center fw-bold">' + inst.balance + '</td><td class="fze main-font text-center">' + inst.total_credited + '</td><td class="fze main-font text-center">' + inst.total_debited + '</td><td class="fze main-font text-center">' + inst.pending_requests + '</td><td class="fze main-font text-center"><button class="btn btn-sm web-btn-2 shadow-none fze topup-btn" data-id="' + inst.id + '" data-name="' + safeName + '">Top-Up</button><button class="btn btn-sm btn-outline-secondary shadow-none fze ms-1 txn-btn" data-id="' + inst.id + '">Transactions</button></td></tr>';
                        });
                        html += '</tbody></table>';
                        $('.wallet-overview-table').html(html);
                    }
                },
                error: function() {
                    $('.wallet-overview-table').html('<p class="fze main-font text-danger text-center">Failed to load wallet data.</p>');
                }
            });
        }

        function loadPendingRequests() {
            $.ajax({
                url: "{{ route('admin-wallet-requests') }}",
                method: 'GET',
                success: function(data) {
                    if (data.status === 200) {
                        if (data.requests.length === 0) {
                            $('.pending-requests-table').html('<p class="fze main-font text-muted">No pending requests.</p>');
                            return;
                        }
                        var html = '<table class="table table-bordered table-hover table-striped"><thead><tr><th class="fze main-font text-capitalize">#</th><th class="fze main-font text-capitalize text-center">institute</th><th class="fze main-font text-capitalize text-center">requested amount</th><th class="fze main-font text-capitalize text-center">payment ref</th><th class="fze main-font text-capitalize text-center">mode</th><th class="fze main-font text-capitalize text-center">payment date</th><th class="fze main-font text-capitalize text-center">screenshot</th><th class="fze main-font text-capitalize text-center">requested at</th><th class="fze main-font text-capitalize text-center">actions</th></tr></thead><tbody>';
                        data.requests.forEach(function(req, i) {
                            var screenshotLink = req.payment_screenshot ? '<a href="/storage/' + req.payment_screenshot + '" target="_blank" class="btn btn-sm btn-outline-primary fze">View</a>' : 'N/A';
                            html += '<tr><th class="fze main-font">' + (i + 1) + '</th><td class="fze main-font text-center text-capitalize">' + req.institute_name + '</td><td class="fze main-font text-center fw-bold">' + req.requested_amount + '</td><td class="fze main-font text-center">' + (req.payment_reference || 'N/A') + '</td><td class="fze main-font text-center">' + (req.payment_mode || 'N/A') + '</td><td class="fze main-font text-center">' + (req.payment_date || 'N/A') + '</td><td class="fze main-font text-center">' + screenshotLink + '</td><td class="fze main-font text-center">' + req.requested_at + '</td><td class="fze main-font text-center"><button class="btn btn-sm btn-success shadow-none fze approve-btn" data-id="' + req.id + '" data-amount="' + req.requested_amount + '">Approve</button><button class="btn btn-sm btn-danger shadow-none fze ms-1 reject-btn" data-id="' + req.id + '">Reject</button></td></tr>';
                        });
                        html += '</tbody></table>';
                        $('.pending-requests-table').html(html);
                    }
                },
                error: function() {
                    $('.pending-requests-table').html('<p class="fze main-font text-danger text-center">Failed to load pending requests.</p>');
                }
            });
        }

        function refreshWallet() {
            loadWalletOverview();
            loadPendingRequests();
        }

        $(document).on('click', '.nav-wallet-overview', function() {
            loadWalletOverview();
        });

        $(document).on('click', '.nav-wallet-pending', function() {
            loadPendingRequests();
        });

        $(document).on('click', '.topup-btn', function() {
            $('#topup-institute-id').val($(this).data('id'));
            $('#topup-institute-name').val($(this).data('name'));
            $('#topup-amount').val('');
            $('#topup-note').val('');
            $('.topup-result').html('');
            $('#walletTopupModal').modal('show');
        });

        $(document).on('click', '.txn-btn', function() {
            var instId = $(this).data('id');
            $.ajax({
                url: ("{{ url('admin/wallet/transactions') }}/" + instId),
                method: 'GET',
                success: function(data) {
                    if (data.status === 200) {
                        if (data.transactions.length === 0) {
                            $('.wallet-transactions-table').html('<p class="fze main-font text-muted text-center">No transaction till now</p>');
                            $('#walletTransactionsModal').modal('show');
                            return;
                        }
                        var html = '<table class="table table-bordered table-hover table-striped"><thead><tr><th class="fze main-font text-capitalize">#</th><th class="fze main-font text-capitalize text-center">date</th><th class="fze main-font text-capitalize text-center">type</th><th class="fze main-font text-capitalize text-center">amount</th><th class="fze main-font text-capitalize text-center">purpose</th><th class="fze main-font text-capitalize text-center">reference</th><th class="fze main-font text-capitalize text-center">balance after</th></tr></thead><tbody>';
                        data.transactions.forEach(function(txn, i) {
                            html += '<tr><th class="fze main-font">' + (i + 1) + '</th><td class="fze main-font text-center">' + txn.created_at + '</td><td class="fze main-font text-center"><span class="badge ' + (txn.type === 'credit' ? 'bg-success' : 'bg-danger') + '">' + txn.type + '</span></td><td class="fze main-font text-center fw-bold">' + txn.amount + '</td><td class="fze main-font text-center text-capitalize">' + txn.purpose.replace(/_/g, ' ') + '</td><td class="fze main-font text-center">' + (txn.reference_id || 'N/A') + '</td><td class="fze main-font text-center">' + txn.balance_after + '</td></tr>';
                        });
                        html += '</tbody></table>';
                        $('.wallet-transactions-table').html(html);
                        $('#walletTransactionsModal').modal('show');
                    }
                },
                error: function() {
                    $('.wallet-transactions-table').html('<p class="fze main-font text-danger text-center">Failed to load transactions.</p>');
                }
            });
        });

        $(document).on('submit', '#wallet-topup-form', function(e) {
            e.preventDefault();
            $.ajax({
                url: "{{ route('admin-wallet-topup') }}",
                method: 'POST',
                data: $(this).serialize(),
                success: function(response) {
                    if (response.status === 200) {
                        $('.topup-result').html('<div class="alert alert-success fze">' + response.message + '</div>');
                        refreshWallet();
                        $('#wallet-topup-form')[0].reset();
                        setTimeout(function() { $('#walletTopupModal').modal('hide'); }, 1500);
                    }
                },
                error: function(xhr) {
                    var msg = 'Something went wrong.';
                    try {
                        var r = JSON.parse(xhr.responseText);
                        msg = r.message || Object.values(r.errors || {}).flat().join('<br>') || msg;
                    } catch(e) {}
                    $('.topup-result').html('<div class="alert alert-danger fze">' + msg + '</div>');
                }
            });
        });

        $(document).on('click', '.approve-btn', function() {
            $('#approve-request-id').val($(this).data('id'));
            $('#approve-requested-amount').val($(this).data('amount'));
            $('#approve-approved-amount').val($(this).data('amount'));
            $('#approve-admin-note').val('');
            $('.approve-result').html('');
            $('#approveRequestModal').modal('show');
        });

        $(document).on('click', '.reject-btn', function() {
            $('#reject-request-id').val($(this).data('id'));
            $('#reject-admin-note').val('');
            $('.reject-result').html('');
            $('#rejectRequestModal').modal('show');
        });

        $(document).on('submit', '#approve-request-form', function(e) {
            e.preventDefault();
            var id = $('#approve-request-id').val();
            $.ajax({
                url: ("{{ url('admin/wallet/requests') }}/" + id + "/approve"),
                method: 'POST',
                data: $(this).serialize(),
                success: function(response) {
                    if (response.status === 200) {
                        $('.approve-result').html('<div class="alert alert-success fze">' + response.message + '</div>');
                        refreshWallet();
                        setTimeout(function() { $('#approveRequestModal').modal('hide'); }, 1500);
                    }
                },
                error: function(xhr) {
                    var msg = 'Something went wrong.';
                    try {
                        var r = JSON.parse(xhr.responseText);
                        msg = r.message || Object.values(r.errors || {}).flat().join('<br>') || msg;
                    } catch(e) {}
                    $('.approve-result').html('<div class="alert alert-danger fze">' + msg + '</div>');
                }
            });
        });

        $(document).on('submit', '#reject-request-form', function(e) {
            e.preventDefault();
            var id = $('#reject-request-id').val();
            $.ajax({
                url: ("{{ url('admin/wallet/requests') }}/" + id + "/reject"),
                method: 'POST',
                data: $(this).serialize(),
                success: function(response) {
                    if (response.status === 200) {
                        $('.reject-result').html('<div class="alert alert-success fze">' + response.message + '</div>');
                        refreshWallet();
                        setTimeout(function() { $('#rejectRequestModal').modal('hide'); }, 1500);
                    }
                },
                error: function(xhr) {
                    var msg = 'Something went wrong.';
                    try {
                        var r = JSON.parse(xhr.responseText);
                        msg = r.message || Object.values(r.errors || {}).flat().join('<br>') || msg;
                    } catch(e) {}
                    $('.reject-result').html('<div class="alert alert-danger fze">' + msg + '</div>');
                }
            });
        });

        checkSeatBeforeAdmission('#applicant-course', '#applicant-session', '#applicant-months');

        // ===== BATCH MONTHS CONFIGURATION =====
        const monthsList = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];

        window.calculateBatchMonths = function(duration) {
            if (!duration) return [];

            if (duration === '1 Month' || duration === '3 Months') {
                return monthsList;
            } else if (duration === '6 Months') {
                return ['January', 'April', 'July', 'October'];
            } else {
                return ['January', 'July'];
            }
        };

        window.getBatchType = function(duration) {
            if (!duration) return '-';
            if (duration === '1 Month' || duration === '3 Months') {
                return 'Monthly';
            } else if (duration === '6 Months') {
                return 'Quarterly';
            } else {
                return 'Semi-Annual';
            }
        };

        // ===== COURSE DETAILS PANEL =====
        function showCourseDetailsPanel(courseSelector, panelSelector) {
            $(courseSelector).on('change', function() {
                const course = $(this).val();

                if (!course) {
                    $(panelSelector).hide();
                    $('#admin-selected-course-eligibility').val('');
                    $('#admin-selected-course-name').val('');
                    return;
                }

                $.ajax({
                    url: '/academics/course-details',
                    type: 'GET',
                    data: { course: course },
                    success: function(response) {
                        if (response.success) {
                            const c = response.course;

                            function formatRupee(amount) {
                                return '\u20B9' + Number(amount).toLocaleString('en-IN');
                            }

                            const panelId = panelSelector.substring(1);
                            $(panelSelector).find('#' + panelId + '-eligibility').val(c.eligibility);
                            $(panelSelector).find('#' + panelId + '-duration').val(c.duration);
                            $(panelSelector).find('#' + panelId + '-admission-fees').val(formatRupee(c.admission_fees));
                            $(panelSelector).find('#' + panelId + '-registration-fees').val(formatRupee(c.registration_fees));
                            $(panelSelector).find('#' + panelId + '-semyearly-fees').val(formatRupee(c.semoryearly_fees));
                            $(panelSelector).find('#' + panelId + '-total-fees').val(formatRupee(c.total_fees));

                            $('#admin-selected-course-eligibility').val(c.eligibility || '');
                            $('#admin-selected-course-name').val(c.course_name || course || '');
                            validateAdminAcademicEligibility($('#admin-last-qualification').val(), c.eligibility || '');

                            $(panelSelector).show();
                        }
                    }
                });
            });
        }

        function getQualificationLevel(value) {
            return (typeof eligibilityLevels !== 'undefined' && eligibilityLevels[value]) ? eligibilityLevels[value] : 0;
        }

        function updateAdminAcademicFields() {
            const lastQualification = $('#admin-last-qualification').val();
            const level = (typeof eligibilityLevels !== 'undefined' && eligibilityLevels[lastQualification]) ? eligibilityLevels[lastQualification] : 0;
            // Scope to the online admission view only — the old-student / 22-26
            // admission forms have their own toggle buttons and must not be hidden
            // when the online admission's qualification select changes.
            const scope = '.online-application-view-data';
            const $tenth = $(scope + ' .class-tenthdetails-form');
            const $twelfth = $(scope + ' .class-twelvethdetails-form');
            const $diploma = $(scope + ' .professional-course-form');
            const $master = $(scope + ' .master-course-form');

            $tenth.hide().find('input').prop('required', false);
            $twelfth.hide().find('input').prop('required', false);
            $diploma.hide().find('input').prop('required', false);
            $master.hide().find('input').prop('required', false);

            if (level >= 1) $tenth.show().find('input').prop('required', true);
            if (level === 2 || level === 3 || level === 5) $twelfth.show().find('input').prop('required', true);

            // Level 3 → Diploma / Graduate, Level 4 → Diploma, Level 5 → Graduation + Master
            if (level === 5) {
                $('#admin-professional-heading').text('Graduation Details');
                $diploma.show().find('input').prop('required', true);
                $master.show().find('input').prop('required', true);
            } else if (level >= 3) {
                $('#admin-professional-heading').text(level === 3 ? 'Diploma / Graduate Details' : 'Diploma / Professional Details');
                $diploma.show().find('input').prop('required', true);
            }
        }

        function validateAdminAcademicEligibility(lastQualification, courseEligibility) {
            const errorContainer = $('#admin-academic-eligibility-error');
            const selectedLevel = getQualificationLevel(lastQualification);
            const requiredLevel = getQualificationLevel(courseEligibility);

            if (!lastQualification) {
                errorContainer.text('Please select your last qualification.');
                errorContainer.show();
                return false;
            }

            if (!courseEligibility) {
                errorContainer.text('Please submit the personal details first!');
                errorContainer.show();
                return false;
            }

            if (selectedLevel < requiredLevel) {
                errorContainer.text('Your selected qualification does not meet the minimum eligibility for the chosen course. Please choose a higher qualification or change the course.');
                errorContainer.show();
                // Hide all academic fields when eligibility doesn't match
                const scope = '.online-application-view-data';
                $(scope + ' .class-tenthdetails-form, ' + scope + ' .class-twelvethdetails-form, ' + scope + ' .professional-course-form, ' + scope + ' .master-course-form').hide().find('input').prop('required', false);
                return false;
            }

            errorContainer.hide();
            return true;
        }

        $(document).on('change', '#admin-last-qualification', function() {
            updateAdminAcademicFields();
            validateAdminAcademicEligibility($(this).val(), $('#admin-selected-course-eligibility').val());
        });

        // ===== POPULATE BATCH MONTHS IN ADMISSION FORMS =====
        function populateBatchMonths(courseSelector, sessionSelector, monthSelector) {
            function populateYearFromSession() {
                const session = $(sessionSelector).val();
                if (!session) {
                    $('#applicant-year').html('<option value="">Choose Year</option>');
                    return;
                }
                const parts = session.split('-');
                if (parts.length === 2 && parts[0] && parts[1]) {
                    // Expand abbreviated years: "2024-25" → "2024", "2025"
                    const year1 = instExpandSessionYear(parts[0], parts[0]);
                    const year2 = instExpandSessionYear(parts[1], year1);
                    let opts = '<option value="">Choose Year</option>';
                    opts += '<option value="' + year1 + '">' + year1 + '</option>';
                    opts += '<option value="' + year2 + '">' + year2 + '</option>';
                    $('#applicant-year').html(opts);
                } else {
                    $('#applicant-year').html('<option value="">Choose Year</option>');
                }
            }
            populateYearFromSession();
            $(courseSelector + ', ' + sessionSelector).on('change', function() {
                const course = $(courseSelector).val();
                const session = $(sessionSelector).val();

                if (!course || !session) {
                    $(monthSelector).html('<option value="">Select Course and Session First</option>');
            populateYearFromSession();
                    return;
                }

                $.ajax({
                    url: '/academics/batches',
                    type: 'GET',
                    data: {
                        course: course,
                        session: session
                    },
                    success: function(response) {
                        if (response.success) {
                            var configured = response.configured_months || [];
                            let options = '<option value="">Select Month</option>';
                            response.batches.forEach(function(month) {
                                // Hide months already configured in CourseSeat (occupied)
                                if (configured.indexOf(month) === -1) {
                                    options += '<option value="' + month + '" class="main-font fze text-capitalize">' + month + '</option>';
                                }
                            });
                            if (options === '<option value="">Select Month</option>') {
                                options = '<option value="">All months added for this session</option>';
                            }
                            $(monthSelector).html(options);
                        }
                    },
                    error: function() {
                        // Fallback to all months if API fails
                        let allMonths = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
                        let options = '<option value="">Select Month</option>';
                        allMonths.forEach(function(month) {
                            options += '<option value="' + month + '" class="main-font fze text-capitalize">' + month + '</option>';
                        });
                        $(monthSelector).html(options);
                    }
                });
            });
        }

        function initBatchMonthsSelector() {
            $('#batch-course, #batch-session').on('change', function() {
                const course = $('#batch-course').val();
                const session = $('#batch-session').val();

                if (!course || !session) {
                    $('#batch-months-selector').html('<p class="fze main-font text-muted mb-0">Select course and session first</p>');
                    $('#batch-type').val('');
                    return;
                }

                // Get course duration from the selected option's data attribute
                const duration = $('#batch-course option:selected').data('duration') || '';
                const batchMonths = calculateBatchMonths(duration);
                const batchType = getBatchType(duration);

                $('#batch-type').val(batchType);
                renderBatchMonthsCheckboxes(batchMonths);
            });
        }

        function renderBatchMonthsCheckboxes(batchMonths) {
            if (batchMonths.length === 0) {
                $('#batch-months-selector').html('<p class="fze main-font text-muted mb-0">No batch months available</p>');
                return;
            }

            let checkboxHTML = '';
            batchMonths.forEach(month => {
                checkboxHTML += `
                    <div class="form-check form-check-inline">
                        <input class="form-check-input batch-month-checkbox" type="checkbox" id="batch-month-${month}" value="${month}" checked>
                        <label class="form-check-label fze main-font" for="batch-month-${month}">
                            ${month}
                        </label>
                    </div>
                `;
            });

            $('#batch-months-selector').html(checkboxHTML);
            updateBatchMonthsHidden();

            $('.batch-month-checkbox').on('change', updateBatchMonthsHidden);
        }

        function updateBatchMonthsHidden() {
            const selectedMonths = [];
            $('.batch-month-checkbox:checked').each(function() {
                selectedMonths.push($(this).val());
            });
            $('#batch-months-for-form').val(JSON.stringify(selectedMonths));
        }

        window.loadBatchScheduleTable = function() {
            $.ajax({
                url: '/academics/batches/fetch',
                type: 'GET',
                success: function(response) {
                    if (response.success && Object.keys(response.data).length > 0) {
                        let html = '';
                        let i = 1;
                        Object.values(response.data).forEach(function(batch) {
                            html += '<tr>';
                            html += `<td class="text-center">${i++}</td>`;
                            html += `<td class="fze">${batch.department || '-'}</td>`;
                            html += `<td class="fze">${batch.course}</td>`;
                            html += `<td class="fze">${batch.session}</td>`;
                            html += `<td class="fze">${batch.batch_type || '-'}</td>`;
                            html += `<td class="fze">${batch.batch_months}</td>`;
                            const statusLabel = batch.status === 'active' ? 'Active' : 'Inactive';
                            const statusBadgeClass = batch.status === 'active' ? 'bg-success' : 'bg-danger';
                            const toggleBtnClass = batch.status === 'active' ? 'btn-success' : 'btn-danger';
                            html += `<td class="text-center"><span class="badge ${statusBadgeClass}">${statusLabel}</span></td>`;
                            html += `<td class="text-center">
                                <button class="btn btn-sm ${toggleBtnClass} me-1 shadow-none fze batch-toggle-status" data-course="${batch.course}" data-session="${batch.session}" title="Click to toggle status">
                                    <i class="bi bi-toggle-on"></i>
                                </button>
                                <button class="btn btn-sm btn-primary me-1 edit-batch-btn" data-course="${batch.course}" data-session="${batch.session}" data-department="${batch.department}" data-months="${batch.batch_months}">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <button class="btn btn-sm btn-danger batch-delete" data-course="${batch.course}" data-session="${batch.session}">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>`;
                            html += '</tr>';
                        });
                        $('#batch-schedule-tbody').html(html);

                        $('.batch-delete').on('click', function() {
                            const course = $(this).data('course');
                            const session = $(this).data('session');
                            if (confirm('Delete batch configuration for ' + course + ' (' + session + ')?')) {
                                $.ajax({
                                    url: '/academics/batches/delete-by-course-session',
                                    type: 'DELETE',
                                    data: {
                                        _token: '{{ csrf_token() }}',
                                        course: course,
                                        session: session
                                    },
                                    success: function() {
                                        loadBatchScheduleTable();
                                    }
                                });
                            }
                        });

                        $('.batch-toggle-status').on('click', function() {
                            const course = $(this).data('course');
                            const session = $(this).data('session');
                            const btn = $(this);
                            btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span>');
                            $.ajax({
                                url: '/academics/batches/toggle-status',
                                type: 'PATCH',
                                data: {
                                    _token: '{{ csrf_token() }}',
                                    course: course,
                                    session: session
                                },
                                success: function(response) {
                                    if (response.success) {
                                        loadBatchScheduleTable();
                                    }
                                },
                                error: function(xhr) {
                                    btn.prop('disabled', false);
                                    const msg = xhr.responseJSON?.message || 'Error toggling status';
                                    alert(msg);
                                }
                            });
                        });
                    } else {
                        $('#batch-schedule-tbody').html('<tr><td colspan="8" class="text-center fze main-font">No records found</td></tr>');
                    }
                }
            });
        }

        initBatchMonthsSelector();

        // ===== ADMISSION FORM INITIALIZATIONS =====
        showCourseDetailsPanel('#applicant-course', '#admin-course-info-panel');
        populateBatchMonths('#applicant-course', '#applicant-session', '#applicant-months');
        checkSeatBeforeAdmission('#applicant-course', '#applicant-session', '#applicant-months');
        // NOTE: the occupied (Seat Configuration) month dropdown is handled solely by
        // loadOccupiedBatchMonths() — it enforces source:'occupied' + department scoping
        // so months only appear when a batch schedule exists for the selected
        // department + course + session. Do NOT also wire populateBatchMonths() here:
        // it hits /academics/batches without source:'occupied', which falls back to all
        // 12 months when no batch is configured and races/overwrites the correct result.

        // Year dropdown: populate from session (same as institute panel)
        $(document).on('change', '#applicant-session', function() {
            var sessionVal = $(this).val();
            if (sessionVal) {
                var parts = sessionVal.split('-');
                if (parts.length === 2 && parts[0] && parts[1]) {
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
        });

        $('#academics-batch-form').on('submit', function(e) {
            e.preventDefault();

            const formData = {
                'batch-department': $('#batch-department').val(),
                'batch-course': $('#batch-course').val(),
                'batch-session': $('#batch-session').val(),
                'batch-months-for-form': $('#batch-months-for-form').val(),
                '_token': '{{ csrf_token() }}'
            };

            if (!formData['batch-course'] || !formData['batch-session']) {
                $('.academics-batch-form-result').html('<div class="alert alert-danger">Please select department, course, and session</div>');
                return;
            }

            $.ajax({
                url: '/academics/batches',
                type: 'POST',
                data: formData,
                success: function(response) {
                    if (response.success) {
                        $('.academics-batch-form-result').html(`<div class="alert alert-success">${response.message}</div>`);
                        loadBatchScheduleTable();
                        // Reset form after successful save
                        $('#academics-batch-form')[0].reset();
                        $('#batch-months-selector').html('<p class="fze main-font text-muted mb-0">Select a course to auto-calculate batch months from its duration</p>');
                        $('#batch-type').val('');
                    }
                },
                error: function(xhr) {
                    const error = xhr.responseJSON?.message || 'Error saving batch';
                    $('.academics-batch-form-result').html(`<div class="alert alert-danger">${error}</div>`);
                }
            });
        });
    });

        // ===================================================================
        // CENTER FEE — ADD SECTION
        // ===================================================================

        // Add Center Fee state: selected dept, saved fees (fetched once per dept),
        // and any unsaved edits captured when navigating between pages.
        let lastCfAddDept = '';
        let cfAddFeesCache = {};        // dept -> { course: feeRow }
        let cfAddPendingEdit = {};      // dept -> { course: {fee1, fee2, fee3, old, consultant} }

        // Capture any unsaved fee inputs on the current page before it is re-rendered.
        function cacheCfAddPageEdits(dept) {
            if (!dept || !cfAddPendingEdit[dept]) cfAddPendingEdit[dept] = {};
            $('#cf-add-tbody tr').each(function () {
                const course = $(this).data('course');
                if (!course) return;
                cfAddPendingEdit[dept][course] = {
                    fee1: $(this).find('.cf-fee1').val(),
                    fee2: $(this).find('.cf-fee2').val(),
                    fee3: $(this).find('.cf-fee3').val(),
                    old: $(this).find('.cf-old-fee').val(),
                    consultant: $(this).find('.cf-consultant-fee').val()
                };
            });
        }

        function loadCenterFeeAddTable(dept, page) {
            if (!dept) {
                $('#cf-add-table-wrapper').hide();
                $('#cf-add-empty').hide();
                $('#cf-add-pagination').empty();
                return;
            }

            // Fetch existing fees once per department to pre-fill inputs
            const fetchFees = function (feeRes) {
                const existingFees = {};
                if (feeRes.data) {
                    feeRes.data.forEach(f => { existingFees[f.course] = f; });
                }
                cfAddFeesCache[dept] = existingFees;
                renderCfAddPage(dept, page);
            };

            if (cfAddFeesCache[dept]) {
                renderCfAddPage(dept, page);
            } else {
                $.get("{{ route('admin-center-fees-fetch') }}", { department: dept }, fetchFees);
            }
        }

        function renderCfAddPage(dept, page) {
            // Fetch courses for this department (paginated)
            $.ajax({
                url: "{{ route('fetchcourse-by-department') }}",
                method: 'POST',
                data: { _token: '{{ csrf_token() }}', department: dept, page: page },
                success: function (res) {
                    if (res.status != 200 || !res.data || res.data.length === 0) {
                        $('#cf-add-table-wrapper').hide();
                        $('#cf-add-empty').show();
                        $('#cf-add-pagination').empty();
                        return;
                    }

                    const courses = res.data;
                    const existingFees = cfAddFeesCache[dept] || {};
                    const pendingEdits = cfAddPendingEdit[dept] || {};
                    const startFrom = ((res.current_page - 1) * res.per_page) + 1;

                    let rows = '';
                    courses.forEach(function (c, index) {
                        const courseName = c.academic_course_name;
                        const existing = existingFees[courseName] || {};
                        // Pending (unsaved) edits override the saved fee values
                        const pending = pendingEdits[courseName] || {};
                        const v1 = pending.fee1 !== undefined ? pending.fee1 : (existing.center_fee1 ?? 0);
                        const v2 = pending.fee2 !== undefined ? pending.fee2 : (existing.center_fee2 ?? 0);
                        const v3 = pending.fee3 !== undefined ? pending.fee3 : (existing.center_fee3 ?? 0);
                        const vo = pending.old !== undefined ? pending.old : (existing.old_fee ?? 0);
                        const vc = pending.consultant !== undefined ? pending.consultant : (existing.consultant_fee ?? 0);
                        rows += `
                            <tr data-course="${courseName}" data-department="${dept}">
                                <td class="fze text-center align-middle">${startFrom + index}</td>
                                <td class="fze main-font text-capitalize align-middle">${courseName}</td>
                                <td><input type="number" class="form-control shadow-none fze main-font cf-fee1 text-center" min="0" step="0.01" value="${v1}" placeholder="0"></td>
                                <td><input type="number" class="form-control shadow-none fze main-font cf-fee2 text-center" min="0" step="0.01" value="${v2}" placeholder="0"></td>
                                <td><input type="number" class="form-control shadow-none fze main-font cf-fee3 text-center" min="0" step="0.01" value="${v3}" placeholder="0"></td>
                                <td><input type="number" class="form-control shadow-none fze main-font cf-old-fee text-center" min="0" step="0.01" value="${vo}" placeholder="0"></td>
                                <td><input type="number" class="form-control shadow-none fze main-font cf-consultant-fee text-center" min="0" step="0.01" value="${vc}" placeholder="0"></td>
                                <td class="text-center align-middle">
                                    <button class="btn btn-sm text-white fze cf-row-save-btn" style="background-color:#7a0202;" data-course="${courseName}" data-dept="${dept}">
                                        <i class="bi bi-save me-1"></i>Save
                                    </button>
                                </td>
                            </tr>`;
                    });

                    $('#cf-add-tbody').html(rows);
                    $('#cf-add-table-wrapper').show();
                    $('#cf-add-empty').hide();

                    // Render pagination controls
                    const current = res.current_page;
                    const last = res.last_page;
                    let paginationHtml = '<nav class="mt-3"><ul class="pagination pagination-sm justify-content-center mb-0">';
                    paginationHtml += `<li class="page-item ${current <= 1 ? 'disabled' : ''}"><a class="page-link cf-add-page-link shadow-none fze" href="#" data-page="${current - 1}">Previous</a></li>`;
                    for (let p = 1; p <= last; p++) {
                        paginationHtml += `<li class="page-item ${p === current ? 'active' : ''}"><a class="page-link cf-add-page-link shadow-none fze" href="#" data-page="${p}">${p}</a></li>`;
                    }
                    paginationHtml += `<li class="page-item ${current >= last ? 'disabled' : ''}"><a class="page-link cf-add-page-link shadow-none fze" href="#" data-page="${current + 1}">Next</a></li>`;
                    paginationHtml += '</ul></nav>';
                    paginationHtml += `<p class="text-center fze text-muted mb-0 mt-1">Showing ${startFrom} to ${Math.min(startFrom + courses.length - 1, res.total)} of ${res.total} courses</p>`;
                    $('#cf-add-pagination').html(paginationHtml);
                },
                error: function () {
                    $('#cf-add-table-wrapper').hide();
                    $('#cf-add-empty').show();
                    $('#cf-add-pagination').empty();
                }
            });
        }

        // Load courses for selected department (page 1) and pre-fill existing fee data
        $('#cf-add-department').on('change', function () {
            const dept = $(this).val();
            if (lastCfAddDept && dept !== lastCfAddDept) {
                // Preserve unsaved edits from the previous department
                cacheCfAddPageEdits(lastCfAddDept);
            }
            lastCfAddDept = dept;
            loadCenterFeeAddTable(dept, 1);
        });

        // Handle pagination link clicks
        $(document).on('click', '.cf-add-page-link', function (e) {
            e.preventDefault();
            if ($(this).closest('li').hasClass('disabled')) return;
            const page = $(this).data('page');
            if (page && lastCfAddDept) {
                cacheCfAddPageEdits(lastCfAddDept);
                loadCenterFeeAddTable(lastCfAddDept, page);
            }
        });

        // Low-level save routine shared by row save and Save All.
        // feeData: { fee1, fee2, fee3, old, consultant }
        // btn: optional row button for per-row visual feedback (null during Save All).
        // onComplete(ok, errorMsg): called once the request finishes.
        function saveCenterFeeData(dept, course, feeData, btn, onComplete, silent) {
            if (btn) btn.prop('disabled', true).html('<i class="bi bi-hourglass-split"></i>');

            $.ajax({
                url: "{{ route('admin-center-fees-save') }}",
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    department: dept,
                    course: course,
                    center_fee1: feeData.fee1,
                    center_fee2: feeData.fee2,
                    center_fee3: feeData.fee3,
                    old_fee: feeData.old,
                    consultant_fee: feeData.consultant
                },
                success: function () {
                    // Saved values are now durable, so drop the pending-edit cache entry
                    if (cfAddPendingEdit[dept] && cfAddPendingEdit[dept][course]) {
                        delete cfAddPendingEdit[dept][course];
                    }
                    if (btn) {
                        btn.prop('disabled', false).html('<i class="bi bi-check-lg me-1"></i>Saved');
                        const row = btn.closest('tr');
                        if (row.length) {
                            row.addClass('table-success');
                            setTimeout(() => { row.removeClass('table-success'); btn.html('<i class="bi bi-save me-1"></i>Save'); }, 2000);
                        }
                    }
                    if (!silent) showLiveToast('success', 'Center Fee', 'Saved for ' + course);
                    if (onComplete) onComplete(true);
                },
                error: function (xhr) {
                    if (btn) btn.prop('disabled', false).html('<i class="bi bi-save me-1"></i>Save');
                    const msg = xhr.responseJSON?.message || 'Error saving fee.';
                    if (!silent) showLiveToast('danger', 'Error', msg);
                    if (onComplete) onComplete(false, msg);
                }
            });
        }

        // Save single row
        $(document).on('click', '.cf-row-save-btn', function () {
            const btn = $(this);
            const row = btn.closest('tr');
            const dept = row.data('department');
            const course = row.data('course');
            const feeData = {
                fee1: row.find('.cf-fee1').val(),
                fee2: row.find('.cf-fee2').val(),
                fee3: row.find('.cf-fee3').val(),
                old: row.find('.cf-old-fee').val(),
                consultant: row.find('.cf-consultant-fee').val()
            };
            saveCenterFeeData(dept, course, feeData, btn, null, false);
        });

        // Save All — persists every course that has unsaved edits across ALL
        // pages (page 1, 2, 3 ...), not just the currently visible page.
        $('#cf-save-all-btn').on('click', function () {
            if (!lastCfAddDept) {
                showLiveToast('warning', 'Center Fee', 'Select a department first.');
                return;
            }
            const btn = $(this);

            // Capture the currently visible page's inputs first so they are
            // included in the batch, then gather every pending edit.
            cacheCfAddPageEdits(lastCfAddDept);
            const pending = cfAddPendingEdit[lastCfAddDept] || {};
            const courses = Object.keys(pending);
            if (courses.length === 0) {
                showLiveToast('info', 'Center Fee', 'No unsaved changes to save.');
                return;
            }

            btn.prop('disabled', true).html('<i class="bi bi-hourglass-split me-2"></i>Saving ' + courses.length + ' course(s)...');

            let completed = 0;
            let failed = 0;
            let firstError = '';

            courses.forEach(function (course) {
                const data = pending[course];
                saveCenterFeeData(lastCfAddDept, course, data, null, function (ok, errMsg) {
                    completed++;
                    if (!ok) {
                        failed++;
                        if (!firstError) firstError = errMsg;
                    }
                    if (completed === courses.length) {
                        btn.prop('disabled', false).html('<i class="bi bi-save me-2"></i>Save All');
                        if (failed > 0) {
                            showLiveToast('danger', 'Center Fee', 'Saved ' + (courses.length - failed) + ' of ' + courses.length + ' courses. ' + (firstError || 'Some failed.'));
                        } else {
                            showLiveToast('success', 'Center Fee', 'Saved ' + courses.length + ' course(s) successfully.');
                        }
                    }
                }, true);
            });
        });

        // ===================================================================
        // CENTER FEE — VIEW SECTION
        // ===================================================================

        // View Center Fee state: selected dept, cached fee records, current page
        let lastCfViewDept = '';
        let cfViewFeesCache = {};   // dept -> { course: feeRow }
        let currentCfViewPage = 1;

        // Load ALL courses of the department (paginated) and merge in saved fees.
        function loadCenterFeeViewTable(dept, page) {
            if (!dept) {
                $('#cf-view-table-wrapper').hide();
                $('#cf-view-empty').hide();
                $('#cf-view-pagination').empty();
                return;
            }
            page = page || 1;

            // Fetch the department's fee records once, then merge into every page
            const fetchFees = function (feeRes) {
                // Ignore stale responses if the admin switched departments meanwhile
                if (dept !== lastCfViewDept) return;
                const feeMap = {};
                if (feeRes.data) {
                    feeRes.data.forEach(f => { feeMap[f.course] = f; });
                }
                cfViewFeesCache[dept] = feeMap;
                renderCfViewPage(dept, page);
            };

            if (cfViewFeesCache[dept]) {
                renderCfViewPage(dept, page);
            } else {
                $.get("{{ route('admin-center-fees-fetch') }}", { department: dept }, fetchFees)
                    .fail(function () {
                        $('#cf-view-table-wrapper').hide();
                        $('#cf-view-empty').show();
                        $('#cf-view-pagination').empty();
                    });
            }
        }

        function renderCfViewPage(dept, page) {
            $.ajax({
                url: "{{ route('fetchcourse-by-department') }}",
                method: 'POST',
                data: { _token: '{{ csrf_token() }}', department: dept, page: page },
                success: function (res) {
                    // Ignore stale responses if the admin switched departments meanwhile
                    if (dept !== lastCfViewDept || currentCfViewPage !== page) return;
                    if (res.status != 200 || !res.data || res.data.length === 0) {
                        $('#cf-view-table-wrapper').hide();
                        $('#cf-view-empty').show();
                        $('#cf-view-pagination').empty();
                        return;
                    }

                    const courses = res.data;
                    const feeMap = cfViewFeesCache[dept] || {};
                    const startFrom = ((res.current_page - 1) * res.per_page) + 1;

                    let rows = '';
                    courses.forEach(function (c, index) {
                        const courseName = c.academic_course_name;
                        const f = feeMap[courseName];
                        const hasFee = !!f;
                        const money = function (v) { return '₹' + (parseFloat(v) || 0).toFixed(2); };
                        const actions = hasFee
                            ? `<button class="btn btn-sm btn-primary fze cf-view-edit-btn me-1"
                                    data-id="${f.id}"
                                    data-course="${courseName}"
                                    data-fee1="${f.center_fee1}"
                                    data-fee2="${f.center_fee2}"
                                    data-fee3="${f.center_fee3}"
                                    data-old="${f.old_fee}"
                                    data-con="${f.consultant_fee}">
                                    <i class="bi bi-pencil"></i> Edit
                                </button>
                                <button class="btn btn-sm btn-danger fze cf-view-delete-btn" data-id="${f.id}" data-course="${courseName}">
                                    <i class="bi bi-trash"></i> Delete
                                </button>`
                            : '<span class="text-muted fze small">Not set</span>';

                        rows += `
                            <tr data-id="${f ? f.id : ''}">
                                <td class="fze text-center align-middle">${startFrom + index}</td>
                                <td class="fze main-font text-capitalize align-middle">${courseName}</td>
                                <td class="fze main-font text-center align-middle">${money(f ? f.center_fee1 : 0)}</td>
                                <td class="fze main-font text-center align-middle">${money(f ? f.center_fee2 : 0)}</td>
                                <td class="fze main-font text-center align-middle">${money(f ? f.center_fee3 : 0)}</td>
                                <td class="fze main-font text-center align-middle">${money(f ? f.old_fee : 0)}</td>
                                <td class="fze main-font text-center align-middle">${money(f ? f.consultant_fee : 0)}</td>
                                <td class="text-center align-middle">${actions}</td>
                            </tr>`;
                    });

                    $('#cf-view-tbody').html(rows);
                    $('#cf-view-table-wrapper').show();
                    $('#cf-view-empty').hide();

                    // Render pagination controls
                    const current = res.current_page;
                    const last = res.last_page;
                    let paginationHtml = '<nav class="mt-3"><ul class="pagination pagination-sm justify-content-center mb-0">';
                    paginationHtml += `<li class="page-item ${current <= 1 ? 'disabled' : ''}"><a class="page-link cf-view-page-link shadow-none fze" href="#" data-page="${current - 1}">Previous</a></li>`;
                    for (let p = 1; p <= last; p++) {
                        paginationHtml += `<li class="page-item ${p === current ? 'active' : ''}"><a class="page-link cf-view-page-link shadow-none fze" href="#" data-page="${p}">${p}</a></li>`;
                    }
                    paginationHtml += `<li class="page-item ${current >= last ? 'disabled' : ''}"><a class="page-link cf-view-page-link shadow-none fze" href="#" data-page="${current + 1}">Next</a></li>`;
                    paginationHtml += '</ul></nav>';
                    paginationHtml += `<p class="text-center fze text-muted mb-0 mt-1">Showing ${startFrom} to ${Math.min(startFrom + courses.length - 1, res.total)} of ${res.total} courses</p>`;
                    $('#cf-view-pagination').html(paginationHtml);
                },
                error: function () {
                    $('#cf-view-table-wrapper').hide();
                    $('#cf-view-empty').show();
                    $('#cf-view-pagination').empty();
                }
            });
        }

        // Department change → reload page 1
        $('#cf-view-department').on('change', function () {
            lastCfViewDept = $(this).val();
            currentCfViewPage = 1;
            loadCenterFeeViewTable(lastCfViewDept, 1);
        });

        // Handle view table pagination clicks
        $(document).on('click', '.cf-view-page-link', function (e) {
            e.preventDefault();
            if ($(this).closest('li').hasClass('disabled')) return;
            const page = $(this).data('page');
            if (page && lastCfViewDept) {
                currentCfViewPage = page;
                loadCenterFeeViewTable(lastCfViewDept, page);
            }
        });

        // Open Edit Modal
        $(document).on('click', '.cf-view-edit-btn', function () {
            const btn = $(this);
            $('#cf-edit-id').val(btn.data('id'));
            $('#cf-edit-course-name').text(btn.data('course'));
            $('#cf-edit-fee1').val(btn.data('fee1'));
            $('#cf-edit-fee2').val(btn.data('fee2'));
            $('#cf-edit-fee3').val(btn.data('fee3'));
            $('#cf-edit-old-fee').val(btn.data('old'));
            $('#cf-edit-consultant-fee').val(btn.data('con'));
            $('.result-cf-edit').html('');
            new bootstrap.Modal(document.getElementById('editCenterFeeModal')).show();
        });

        // Save from Edit Modal
        $('#cf-edit-save-btn').on('click', function () {
            const btn = $(this);
            const id      = $('#cf-edit-id').val();
            const course  = $('#cf-edit-course-name').text();
            const dept    = $('#cf-view-department').val();
            const fee1    = $('#cf-edit-fee1').val();
            const fee2    = $('#cf-edit-fee2').val();
            const fee3    = $('#cf-edit-fee3').val();
            const oldFee  = $('#cf-edit-old-fee').val();
            const conFee  = $('#cf-edit-consultant-fee').val();

            btn.prop('disabled', true).html('<i class="bi bi-hourglass-split me-2"></i>Saving...');

            $.ajax({
                url: "{{ route('admin-center-fees-save') }}",
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    department: dept,
                    course: course,
                    center_fee1: fee1,
                    center_fee2: fee2,
                    center_fee3: fee3,
                    old_fee: oldFee,
                    consultant_fee: conFee
                },
                success: function () {
                    btn.prop('disabled', false).html('<i class="bi bi-save me-2"></i>Save Changes');
                    $('.result-cf-edit').html('<div class="alert alert-success fze">Saved successfully!</div>');
                    setTimeout(() => {
                        $('#editCenterFeeModal').modal('hide');
                        // Fee data changed — drop the cache and reload the current page
                        delete cfViewFeesCache[dept];
                        loadCenterFeeViewTable(dept, currentCfViewPage);
                    }, 800);
                },
                error: function (xhr) {
                    btn.prop('disabled', false).html('<i class="bi bi-save me-2"></i>Save Changes');
                    const msg = xhr.responseJSON?.message || 'Error saving changes.';
                    $('.result-cf-edit').html(`<div class="alert alert-danger fze">${msg}</div>`);
                }
            });
        });

        // Delete row
        $(document).on('click', '.cf-view-delete-btn', function () {
            const id     = $(this).data('id');
            const course = $(this).data('course');
            const dept   = $('#cf-view-department').val();

            if (!confirm(`Delete center fee for "${course}"? This cannot be undone.`)) return;

            $.ajax({
                url: `/admin/center-fees/${id}`,
                method: 'DELETE',
                data: { _token: '{{ csrf_token() }}' },
                success: function () {
                    showLiveToast('success', 'Deleted', `Center fee for "${course}" removed.`);
                    delete cfViewFeesCache[dept];
                    loadCenterFeeViewTable(dept, currentCfViewPage);
                },
                error: function () {
                    showLiveToast('danger', 'Error', 'Failed to delete. Please try again.');
                }
            });
        });

        // Reload view table when switching to view section via nav (fresh data —
        // fees may have been changed in the Add section while we were away)
        $(document).on('click', '.nav-institute-center-fee-view', function () {
            const dept = $('#cf-view-department').val();
            if (dept) {
                delete cfViewFeesCache[dept];
                loadCenterFeeViewTable(dept, currentCfViewPage);
            }
        });

        // ===================================================================
        // OLD ACADEMIC — CENTER FEE (ADD SECTION)
        // ===================================================================

        // Add Old Center Fee state: selected dept, saved fees (fetched once per dept),
        // and any unsaved edits captured when navigating between pages.
        let lastOcfAddDept = '';
        let ocfAddFeesCache = {};        // dept -> { course: feeRow }
        let ocfAddPendingEdit = {};      // dept -> { course: {old1, old2, old3, consultant} }
        let ocfAddCourses = [];          // courses of the current dept (cached for pagination)
        let ocfAddPage = 1;              // current page (1-based)
        let ocfAddLoadToken = 0;         // guards against stale AJAX responses
        const OCF_PAGE_SIZE = 10;        // rows per page

        // Capture any unsaved fee inputs on the current page before re-render.
        function cacheOcfAddPageEdits(dept) {
            if (!dept || !ocfAddPendingEdit[dept]) ocfAddPendingEdit[dept] = {};
            $('#ocf-add-tbody tr').each(function () {
                const course = $(this).data('course');
                if (!course) return;
                ocfAddPendingEdit[dept][course] = {
                    old1: $(this).find('.ocf-old-fee1').val(),
                    old2: $(this).find('.ocf-old-fee2').val(),
                    old3: $(this).find('.ocf-old-fee3').val(),
                    consultant: $(this).find('.ocf-consultant-fee').val()
                };
            });
        }

        // Shared client-side pagination bar: "Showing X–Y of N" + « prev, windowed
        // page numbers, next ». No-op if the container is missing or only 1 page.
        function renderOcfPagination(containerSel, totalPages, currentPage, start, shown, total, linkClass) {
            const $bar = $(containerSel);
            if (!$bar.length) return;
            if (!total || totalPages <= 1) { $bar.empty(); return; }

            let html = '<span class="fze main-font me-3">Showing ' + (start + 1) + '–' + (start + shown) + ' of ' + total + '</span>';
            html += '<ul class="pagination pagination-sm mb-0">';
            html += '<li class="page-item ' + (currentPage === 1 ? 'disabled' : '') + '">'
                  + '<a href="javascript:void(0)" class="page-link ' + linkClass + ' shadow-none" data-page="' + (currentPage - 1) + '">&laquo;</a></li>';

            let from = Math.max(1, currentPage - 3);
            let to = Math.min(totalPages, from + 6);
            from = Math.max(1, to - 6);
            for (let p = from; p <= to; p++) {
                html += '<li class="page-item ' + (p === currentPage ? 'active' : '') + '">'
                      + '<a href="javascript:void(0)" class="page-link ' + linkClass + ' shadow-none" data-page="' + p + '">' + p + '</a></li>';
            }

            html += '<li class="page-item ' + (currentPage === totalPages ? 'disabled' : '') + '">'
                  + '<a href="javascript:void(0)" class="page-link ' + linkClass + ' shadow-none" data-page="' + (currentPage + 1) + '">&raquo;</a></li>';
            html += '</ul>';
            $bar.html(html);
        }

        function loadOcfAddTable(dept) {
            if (!dept) {
                $('#ocf-add-table-wrapper').hide();
                $('#ocf-add-empty').hide();
                return;
            }

            // Fetch courses of this department once (cached for instant pagination).
            const fetchOcfAddCourses = function (deptName) {
                const token = ++ocfAddLoadToken;
                $.ajax({
                    url: "{{ route('academics-old-fetch-courses-by-dept') }}",
                    method: 'POST',
                    data: { _token: '{{ csrf_token() }}', department: deptName },
                    success: function (res) {
                        if (token !== ocfAddLoadToken) return; // stale response
                        ocfAddCourses = res.courses || [];
                        renderOcfAddPage(deptName);
                    },
                    error: function () {
                        $('#ocf-add-table-wrapper').hide();
                        $('#ocf-add-empty').show();
                    }
                });
            };

            // Fetch existing fees once per department to pre-fill inputs
            const fetchFees = function (feeRes) {
                const existingFees = {};
                if (feeRes.data) {
                    feeRes.data.forEach(f => { existingFees[f.course] = f; });
                }
                ocfAddFeesCache[dept] = existingFees;
                fetchOcfAddCourses(dept);
            };

            if (ocfAddFeesCache[dept]) {
                fetchOcfAddCourses(dept);
            } else {
                $.get("{{ route('academics-old-center-fees-fetch') }}", { department: dept }, fetchFees);
            }
        }

        // Render only the current page (OCF_PAGE_SIZE rows) of the dept's course
        // table, with continuous serial numbers and a pagination bar.
        function renderOcfAddPage(dept) {
            if (dept !== lastOcfAddDept) return; // stale render guard
            if (ocfAddCourses.length === 0) {
                $('#ocf-add-table-wrapper').hide();
                $('#ocf-add-empty').show();
                $('#ocf-add-pagination').empty();
                return;
            }

            const total = ocfAddCourses.length;
            const totalPages = Math.max(1, Math.ceil(total / OCF_PAGE_SIZE));
            if (ocfAddPage > totalPages) ocfAddPage = totalPages;
            if (ocfAddPage < 1) ocfAddPage = 1;

            const start = (ocfAddPage - 1) * OCF_PAGE_SIZE;
            const pageCourses = ocfAddCourses.slice(start, start + OCF_PAGE_SIZE);
            const existingFees = ocfAddFeesCache[dept] || {};
            const pendingEdits = ocfAddPendingEdit[dept] || {};

            let rows = '';
            pageCourses.forEach(function (c, idx) {
                const index = start + idx + 1; // continuous serial across pages
                const courseName = c.course;
                const existing = existingFees[courseName] || {};
                // Pending (unsaved) edits override the saved fee values
                const pending = pendingEdits[courseName] || {};
                const v1 = pending.old1 !== undefined ? pending.old1 : (existing.old_fee1 ?? 0);
                const v2 = pending.old2 !== undefined ? pending.old2 : (existing.old_fee2 ?? 0);
                const v3 = pending.old3 !== undefined ? pending.old3 : (existing.old_fee3 ?? 0);
                const vc = pending.consultant !== undefined ? pending.consultant : (existing.consultant_fee ?? 0);
                rows += `
                            <tr data-course="${courseName}" data-department="${dept}">
                                <td class="fze text-center align-middle">${index}</td>
                                <td class="fze main-font text-capitalize align-middle">${courseName}</td>
                                <td><input type="number" class="form-control shadow-none fze main-font ocf-old-fee1 text-center" min="0" step="0.01" value="${v1}" placeholder="0"></td>
                                <td><input type="number" class="form-control shadow-none fze main-font ocf-old-fee2 text-center" min="0" step="0.01" value="${v2}" placeholder="0"></td>
                                <td><input type="number" class="form-control shadow-none fze main-font ocf-old-fee3 text-center" min="0" step="0.01" value="${v3}" placeholder="0"></td>
                                <td><input type="number" class="form-control shadow-none fze main-font ocf-consultant-fee text-center" min="0" step="0.01" value="${vc}" placeholder="0"></td>
                                <td class="text-center align-middle">
                                    <button class="btn btn-sm text-white fze ocf-row-save-btn" style="background-color:#7a0202;" data-course="${courseName}" data-dept="${dept}">
                                        <i class="bi bi-save me-1"></i>Save
                                    </button>
                                </td>
                            </tr>`;
            });

            $('#ocf-add-tbody').html(rows);
            $('#ocf-add-table-wrapper').show();
            $('#ocf-add-empty').hide();
            renderOcfPagination('#ocf-add-pagination', totalPages, ocfAddPage, start, pageCourses.length, total, 'ocf-add-page-link');
        }

        // Cache edits live as the user types so unsaved values survive pagination
        // and department switches (Save All collects them from every page).
        $(document).on('input', '#ocf-add-tbody .ocf-old-fee1, #ocf-add-tbody .ocf-old-fee2, #ocf-add-tbody .ocf-old-fee3, #ocf-add-tbody .ocf-consultant-fee', function () {
            const row = $(this).closest('tr');
            const course = row.data('course');
            const dept = row.data('department');
            if (!course || !dept) return;
            if (!ocfAddPendingEdit[dept]) ocfAddPendingEdit[dept] = {};
            ocfAddPendingEdit[dept][course] = {
                old1: row.find('.ocf-old-fee1').val(),
                old2: row.find('.ocf-old-fee2').val(),
                old3: row.find('.ocf-old-fee3').val(),
                consultant: row.find('.ocf-consultant-fee').val()
            };
        });

        // Add-section pagination navigation
        $(document).on('click', '.ocf-add-page-link', function (e) {
            e.preventDefault();
            const p = parseInt($(this).data('page'), 10);
            const totalPages = Math.max(1, Math.ceil(ocfAddCourses.length / OCF_PAGE_SIZE));
            if (isNaN(p) || p < 1 || p > totalPages || p === ocfAddPage) return;
            cacheOcfAddPageEdits(lastOcfAddDept); // keep any visible unsaved edits
            ocfAddPage = p;
            renderOcfAddPage(lastOcfAddDept);
        });

        // Populate the add-section department dropdown, preserving the previous
        // selection so navigating away and back doesn't reset the admin's state.
        function loadOcfAddDepartments() {
            const prev = $('#ocf-add-department').val();
            $.get('{{ route("academics-old-fetch-departments") }}', function(res) {
                if (res && res.length > 0) {
                    var html = '<option value="">-- Select Department --</option>';
                    $.each(res, function(i, item) {
                        if (item.department) {
                            html += '<option value="' + item.department + '">' + item.department + '</option>';
                        }
                    });
                    $('#ocf-add-department').html(html).val(prev);
                }
            });
        }

        // Load courses for selected department (page 1) and pre-fill existing fee data
        $('#ocf-add-department').on('change', function () {
            const dept = $(this).val();
            if (lastOcfAddDept && dept !== lastOcfAddDept) {
                // Preserve unsaved edits from the previous department
                cacheOcfAddPageEdits(lastOcfAddDept);
            }
            lastOcfAddDept = dept;
            ocfAddPage = 1;
            ocfAddCourses = [];
            loadOcfAddTable(dept);
        });

        // Low-level save routine shared by row save and Save All.
        // feeData: { old1, old2, old3, consultant }
        function saveOcfFeeData(dept, course, feeData, btn, onComplete, silent) {
            if (btn) btn.prop('disabled', true).html('<i class="bi bi-hourglass-split"></i>');

            $.ajax({
                url: "{{ route('academics-old-center-fees-save') }}",
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    department: dept,
                    course: course,
                    old_fee1: feeData.old1,
                    old_fee2: feeData.old2,
                    old_fee3: feeData.old3,
                    consultant_fee: feeData.consultant
                },
                success: function () {
                    if (ocfAddPendingEdit[dept] && ocfAddPendingEdit[dept][course]) {
                        delete ocfAddPendingEdit[dept][course];
                    }
                    // Keep the fees cache fresh so a re-render (e.g. after paging)
                    // shows the just-saved values.
                    if (!ocfAddFeesCache[dept]) ocfAddFeesCache[dept] = {};
                    ocfAddFeesCache[dept][course] = {
                        old_fee1: feeData.old1,
                        old_fee2: feeData.old2,
                        old_fee3: feeData.old3,
                        consultant_fee: feeData.consultant
                    };
                    if (btn) {
                        btn.prop('disabled', false).html('<i class="bi bi-check-lg me-1"></i>Saved');
                        const row = btn.closest('tr');
                        if (row.length) {
                            row.addClass('table-success');
                            setTimeout(() => { row.removeClass('table-success'); btn.html('<i class="bi bi-save me-1"></i>Save'); }, 2000);
                        }
                    }
                    if (!silent) showLiveToast('success', 'Old Center Fee', 'Saved for ' + course);
                    if (onComplete) onComplete(true);
                },
                error: function (xhr) {
                    if (btn) btn.prop('disabled', false).html('<i class="bi bi-save me-1"></i>Save');
                    const msg = xhr.responseJSON?.message || 'Error saving fee.';
                    if (!silent) showLiveToast('danger', 'Error', msg);
                    if (onComplete) onComplete(false, msg);
                }
            });
        }

        // Save single row
        $(document).on('click', '.ocf-row-save-btn', function () {
            const btn = $(this);
            const row = btn.closest('tr');
            const dept = row.data('department');
            const course = row.data('course');
            const feeData = {
                old1: row.find('.ocf-old-fee1').val(),
                old2: row.find('.ocf-old-fee2').val(),
                old3: row.find('.ocf-old-fee3').val(),
                consultant: row.find('.ocf-consultant-fee').val()
            };
            saveOcfFeeData(dept, course, feeData, btn, null, false);
        });

        // Save All — persists every course that has unsaved edits
        $('#ocf-save-all-btn').on('click', function () {
            if (!lastOcfAddDept) {
                showLiveToast('warning', 'Old Center Fee', 'Select a department first.');
                return;
            }
            const btn = $(this);

            cacheOcfAddPageEdits(lastOcfAddDept);
            const pending = ocfAddPendingEdit[lastOcfAddDept] || {};
            const courses = Object.keys(pending);
            if (courses.length === 0) {
                showLiveToast('info', 'Old Center Fee', 'No unsaved changes to save.');
                return;
            }

            btn.prop('disabled', true).html('<i class="bi bi-hourglass-split me-2"></i>Saving ' + courses.length + ' course(s)...');

            let completed = 0;
            let failed = 0;
            let firstError = '';

            courses.forEach(function (course) {
                const data = pending[course];
                saveOcfFeeData(lastOcfAddDept, course, data, null, function (ok, errMsg) {
                    completed++;
                    if (!ok) {
                        failed++;
                        if (!firstError) firstError = errMsg;
                    }
                    if (completed === courses.length) {
                        btn.prop('disabled', false).html('<i class="bi bi-save me-2"></i>Save All');
                        if (failed > 0) {
                            showLiveToast('danger', 'Old Center Fee', 'Saved ' + (courses.length - failed) + ' of ' + courses.length + ' courses. ' + (firstError || 'Some failed.'));
                        } else {
                            showLiveToast('success', 'Old Center Fee', 'Saved ' + courses.length + ' course(s) successfully.');
                        }
                    }
                }, true);
            });
        });

        $(document).on('click', '.nav-academics-old-center-fee-add', function () {
            loadOcfAddDepartments();
            if (lastOcfAddDept) {
                // Refresh the course list (new courses may have been added elsewhere)
                // while preserving unsaved edits — those are cached live as the user types.
                cacheOcfAddPageEdits(lastOcfAddDept);
                ocfAddCourses = [];
                loadOcfAddTable(lastOcfAddDept);
            }
        });

        // ===================================================================
        // OLD ACADEMIC — CENTER FEE (VIEW SECTION)
        // ===================================================================

        let lastOcfViewDept = '';
        let ocfViewFeesCache = {};   // dept -> { course: feeRow }
        let ocfViewCourses = [];     // courses of the current dept (cached for pagination)
        let ocfViewPage = 1;         // current page (1-based)

        // Load the department's courses (cached for pagination) and merge in saved fees.
        function loadOcfViewTable(dept) {
            if (!dept) {
                $('#ocf-view-table-wrapper').hide();
                $('#ocf-view-empty').hide();
                return;
            }

            const fetchOcfViewCourses = function (deptName) {
                $.ajax({
                    url: "{{ route('academics-old-fetch-courses-by-dept') }}",
                    method: 'POST',
                    data: { _token: '{{ csrf_token() }}', department: deptName },
                    success: function (res) {
                        if (deptName !== lastOcfViewDept) return; // stale response
                        ocfViewCourses = res.courses || [];
                        renderOcfViewPage(deptName);
                    },
                    error: function () {
                        $('#ocf-view-table-wrapper').hide();
                        $('#ocf-view-empty').show();
                    }
                });
            };

            const fetchFees = function (feeRes) {
                if (dept !== lastOcfViewDept) return;
                const feeMap = {};
                if (feeRes.data) {
                    feeRes.data.forEach(f => { feeMap[f.course] = f; });
                }
                ocfViewFeesCache[dept] = feeMap;
                fetchOcfViewCourses(dept);
            };

            if (ocfViewFeesCache[dept]) {
                fetchOcfViewCourses(dept);
            } else {
                $.get("{{ route('academics-old-center-fees-fetch') }}", { department: dept }, fetchFees)
                    .fail(function () {
                        $('#ocf-view-table-wrapper').hide();
                        $('#ocf-view-empty').show();
                    });
            }
        }

        // Render only the current page (OCF_PAGE_SIZE rows) of the dept's course
        // table, with continuous serial numbers and a pagination bar.
        function renderOcfViewPage(dept) {
            if (dept !== lastOcfViewDept) return;
            if (ocfViewCourses.length === 0) {
                $('#ocf-view-table-wrapper').hide();
                $('#ocf-view-empty').show();
                $('#ocf-view-pagination').empty();
                return;
            }

            const total = ocfViewCourses.length;
            const totalPages = Math.max(1, Math.ceil(total / OCF_PAGE_SIZE));
            if (ocfViewPage > totalPages) ocfViewPage = totalPages;
            if (ocfViewPage < 1) ocfViewPage = 1;

            const start = (ocfViewPage - 1) * OCF_PAGE_SIZE;
            const pageCourses = ocfViewCourses.slice(start, start + OCF_PAGE_SIZE);
            const feeMap = ocfViewFeesCache[dept] || {};

            let rows = '';
            pageCourses.forEach(function (c, idx) {
                const index = start + idx + 1; // continuous serial across pages
                const courseName = c.course;
                const f = feeMap[courseName];
                const hasFee = !!f;
                const money = function (v) { return '₹' + (parseFloat(v) || 0).toFixed(2); };
                const actions = hasFee
                    ? `<button class="btn btn-sm btn-primary fze ocf-view-edit-btn me-1"
                                    data-id="${f.id}"
                                    data-course="${courseName}"
                                    data-old1="${f.old_fee1}"
                                    data-old2="${f.old_fee2}"
                                    data-old3="${f.old_fee3}"
                                    data-con="${f.consultant_fee}">
                                    <i class="bi bi-pencil"></i> Edit
                                </button>
                                <button class="btn btn-sm btn-danger fze ocf-view-delete-btn" data-id="${f.id}" data-course="${courseName}">
                                    <i class="bi bi-trash"></i> Delete
                                </button>`
                    : '<span class="text-muted fze small">Not set</span>';

                rows += `
                            <tr data-id="${f ? f.id : ''}">
                                <td class="fze text-center align-middle">${index}</td>
                                <td class="fze main-font text-capitalize align-middle">${courseName}</td>
                                <td class="fze main-font text-center align-middle">${money(f ? f.old_fee1 : 0)}</td>
                                <td class="fze main-font text-center align-middle">${money(f ? f.old_fee2 : 0)}</td>
                                <td class="fze main-font text-center align-middle">${money(f ? f.old_fee3 : 0)}</td>
                                <td class="fze main-font text-center align-middle">${money(f ? f.consultant_fee : 0)}</td>
                                <td class="text-center align-middle">${actions}</td>
                            </tr>`;
            });

            $('#ocf-view-tbody').html(rows);
            $('#ocf-view-table-wrapper').show();
            $('#ocf-view-empty').hide();
            renderOcfPagination('#ocf-view-pagination', totalPages, ocfViewPage, start, pageCourses.length, total, 'ocf-view-page-link');
        }

        function loadOcfViewDepartments() {
            const prev = $('#ocf-view-department').val();
            $.get('{{ route("academics-old-fetch-departments") }}', function(res) {
                if (res && res.length > 0) {
                    var html = '<option value="">-- Select Department --</option>';
                    $.each(res, function(i, item) {
                        if (item.department) {
                            html += '<option value="' + item.department + '">' + item.department + '</option>';
                        }
                    });
                    $('#ocf-view-department').html(html).val(prev);
                }
            });
        }

        $('#ocf-view-department').on('change', function () {
            lastOcfViewDept = $(this).val();
            ocfViewPage = 1;
            ocfViewCourses = [];
            loadOcfViewTable(lastOcfViewDept);
        });

        // View-section pagination navigation
        $(document).on('click', '.ocf-view-page-link', function (e) {
            e.preventDefault();
            const p = parseInt($(this).data('page'), 10);
            const totalPages = Math.max(1, Math.ceil(ocfViewCourses.length / OCF_PAGE_SIZE));
            if (isNaN(p) || p < 1 || p > totalPages || p === ocfViewPage) return;
            ocfViewPage = p;
            renderOcfViewPage(lastOcfViewDept);
        });

        // Open Edit Modal
        $(document).on('click', '.ocf-view-edit-btn', function () {
            const btn = $(this);
            $('#ocf-edit-id').val(btn.data('id'));
            $('#ocf-edit-course-name').text(btn.data('course'));
            $('#ocf-edit-old-fee1').val(btn.data('old1'));
            $('#ocf-edit-old-fee2').val(btn.data('old2'));
            $('#ocf-edit-old-fee3').val(btn.data('old3'));
            $('#ocf-edit-consultant-fee').val(btn.data('con'));
            $('.result-ocf-edit').html('');
            new bootstrap.Modal(document.getElementById('editOldCenterFeeModal')).show();
        });

        // Save from Edit Modal
        $('#ocf-edit-save-btn').on('click', function () {
            const btn = $(this);
            const course  = $('#ocf-edit-course-name').text();
            const dept    = $('#ocf-view-department').val();
            const old1    = $('#ocf-edit-old-fee1').val();
            const old2    = $('#ocf-edit-old-fee2').val();
            const old3    = $('#ocf-edit-old-fee3').val();
            const conFee  = $('#ocf-edit-consultant-fee').val();

            btn.prop('disabled', true).html('<i class="bi bi-hourglass-split me-2"></i>Saving...');

            $.ajax({
                url: "{{ route('academics-old-center-fees-save') }}",
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    department: dept,
                    course: course,
                    old_fee1: old1,
                    old_fee2: old2,
                    old_fee3: old3,
                    consultant_fee: conFee
                },
                success: function () {
                    btn.prop('disabled', false).html('<i class="bi bi-save me-2"></i>Save Changes');
                    $('.result-ocf-edit').html('<div class="alert alert-success fze">Saved successfully!</div>');
                    setTimeout(() => {
                        $('#editOldCenterFeeModal').modal('hide');
                        delete ocfViewFeesCache[dept];
                        loadOcfViewTable(dept);
                    }, 800);
                },
                error: function (xhr) {
                    btn.prop('disabled', false).html('<i class="bi bi-save me-2"></i>Save Changes');
                    const msg = xhr.responseJSON?.message || 'Error saving changes.';
                    $('.result-ocf-edit').html(`<div class="alert alert-danger fze">${msg}</div>`);
                }
            });
        });

        // Delete row
        $(document).on('click', '.ocf-view-delete-btn', function () {
            const id     = $(this).data('id');
            const course = $(this).data('course');
            const dept   = $('#ocf-view-department').val();

            if (!confirm(`Delete old center fee for "${course}"? This cannot be undone.`)) return;

            $.ajax({
                url: `/academics-old/center-fees/${id}`,
                method: 'DELETE',
                data: { _token: '{{ csrf_token() }}' },
                success: function () {
                    showLiveToast('success', 'Deleted', `Old center fee for "${course}" removed.`);
                    delete ocfViewFeesCache[dept];
                    loadOcfViewTable(dept);
                },
                error: function () {
                    showLiveToast('danger', 'Error', 'Failed to delete. Please try again.');
                }
            });
        });

        // Reload view table when switching to view section via nav (fresh data)
        $(document).on('click', '.nav-academics-old-center-fee-view', function () {
            loadOcfViewDepartments();
            if (lastOcfViewDept) {
                delete ocfViewFeesCache[lastOcfViewDept];
                loadOcfViewTable(lastOcfViewDept);
            }
        });

        // ===================================================================
        // INSTITUTE AFFILIATION — ADD & LIST
        // ===================================================================

        const AFF_FIELD_LABELS = {
            affiliation_type: 'Affiliation Type',
            scope_of_affiliation: 'Scope of Affiliation',
            level_of_courses: 'Level of Courses'
        };

        function loadInstituteAffiliations() {
            $.get("{{ route('admin-institute-affiliations-fetch') }}", function (res) {
                const rows = (res.data || []);
                if (rows.length === 0) {
                    $('#affiliation-list-tbody').html(`
                        <tr>
                            <td colspan="4" class="text-center text-muted fze py-4">
                                <i class="bi bi-info-circle me-2"></i>No affiliation options added yet.
                            </td>
                        </tr>`);
                    return;
                }

                let html = '';
                rows.forEach(function (a, index) {
                    html += `
                        <tr data-id="${a.id}">
                            <td class="fze text-center align-middle">${index + 1}</td>
                            <td class="fze main-font align-middle">${AFF_FIELD_LABELS[a.field_type] || a.field_type}</td>
                            <td class="fze main-font align-middle">${a.value}</td>
                            <td class="text-center align-middle">
                                <button class="btn btn-sm btn-danger fze affiliation-delete-btn" data-id="${a.id}" data-value="${a.value}">
                                    <i class="bi bi-trash"></i> Delete
                                </button>
                            </td>
                        </tr>`;
                });
                $('#affiliation-list-tbody').html(html);
            }).fail(function () {
                $('#affiliation-list-tbody').html(`
                    <tr>
                        <td colspan="4" class="text-center text-danger fze py-4">
                            <i class="bi bi-exclamation-triangle me-2"></i>Failed to load affiliation options.
                        </td>
                    </tr>`);
            });
        }

        function resetAffiliationForm() {
            $('#institute-affiliation-form')[0].reset();
            $('#affiliation-save-btn').html('<i class="bi bi-plus-lg me-2"></i>Add');
        }

        // Load list when navigating to the section
        $(document).on('click', '.nav-institute-affiliation', function () {
            loadInstituteAffiliations();
        });

        // Refresh button
        $('#affiliation-refresh-btn').on('click', function () {
            loadInstituteAffiliations();
            showLiveToast('success', 'Affiliation', 'List refreshed.');
        });

        // Save (add)
        $('#institute-affiliation-form').on('submit', function (e) {
            e.preventDefault();
            const btn = $('#affiliation-save-btn');

            btn.prop('disabled', true).html('<i class="bi bi-hourglass-split me-2"></i>Saving...');

            $.ajax({
                url: "{{ route('admin-institute-affiliations-save') }}",
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    field_type: $('#affiliation-field').val(),
                    value: $('#affiliation-value').val()
                },
                success: function (res) {
                    btn.prop('disabled', false);
                    showLiveToast('success', 'Affiliation', res.message || 'Affiliation option added successfully.');
                    resetAffiliationForm();
                    loadInstituteAffiliations();
                },
                error: function (xhr) {
                    btn.prop('disabled', false);
                    const msg = xhr.responseJSON?.errors ? Object.values(xhr.responseJSON.errors)[0][0] : (xhr.responseJSON?.message || 'Error saving affiliation option.');
                    showLiveToast('danger', 'Error', msg);
                }
            });
        });

        // Delete
        $(document).on('click', '.affiliation-delete-btn', function () {
            const btn = $(this);
            const id = btn.data('id');
            const value = btn.data('value');

            if (!confirm(`Delete affiliation option "${value}"? This cannot be undone.`)) return;

            $.ajax({
                url: `/admin/institute-affiliations/${id}`,
                method: 'DELETE',
                data: { _token: '{{ csrf_token() }}' },
                success: function (res) {
                    showLiveToast('success', 'Deleted', res.message || 'Affiliation option deleted.');
                    loadInstituteAffiliations();
                },
                error: function () {
                    showLiveToast('danger', 'Error', 'Failed to delete. Please try again.');
                }
            });
        });

        // ─── Edit Batch Schedule Modal ────────────────────────────────────────
        $(document).on('click', '.edit-batch-btn', function() {
            const course     = $(this).data('course');
            const session    = $(this).data('session');
            const department = $(this).data('department');
            const months     = ($(this).data('months') || '').split(', ').map(m => m.trim()).filter(Boolean);

            $('#edit-batch-course').val(course);
            $('#edit-batch-session').val(session);
            $('#edit-batch-department').val(department);
            $('#edit-batch-course-display').val(course);
            $('#edit-batch-session-display').val(session);
            $('#edit-batch-department-display').val(department);
            $('#edit-batch-type-display').val('');

            $('.edit-batch-modal-result').html('');
            $('#edit-batch-months-selector').html('<p class="fze main-font text-muted mb-0">Loading allowed batch months...</p>');
            new bootstrap.Modal(document.getElementById('edit-batch-modal')).show();

            $.ajax({
                url: '/academics/course-details',
                type: 'GET',
                data: { course: course },
                success: function(response) {
                    if (!response.success || !response.course) {
                        renderEditBatchMonthsCheckboxes(months, months);
                        $('#edit-batch-type-display').val('-');
                        return;
                    }

                    const duration = response.course.duration || '';
                    const allowedMonths = calculateBatchMonths(duration);
                    $('#edit-batch-type-display').val(getBatchType(duration));
                    renderEditBatchMonthsCheckboxes(allowedMonths, months);
                },
                error: function() {
                    renderEditBatchMonthsCheckboxes(months, months);
                    $('#edit-batch-type-display').val('-');
                }
            });
        });

        function renderEditBatchMonthsCheckboxes(allowedMonths, selectedMonths) {
            if (!allowedMonths || allowedMonths.length === 0) {
                $('#edit-batch-months-selector').html('<p class="fze main-font text-muted mb-0">No batch months available</p>');
                return;
            }

            let html = '<div class="row">';
            allowedMonths.forEach(function(month) {
                const checked = selectedMonths.includes(month) ? 'checked' : '';
                html += `
                    <div class="col-md-3 mb-2">
                        <div class="form-check">
                            <input class="form-check-input edit-batch-month-cb" type="checkbox" value="${month}" id="edit-batch-${month.toLowerCase() }" ${checked}>
                            <label class="form-check-label fze main-font" for="edit-batch-${month.toLowerCase()}">${month}</label>
                        </div>
                    </div>
                `;
            });
            html += '</div>';
            $('#edit-batch-months-selector').html(html);
        }

        $('#edit-batch-save-btn').on('click', function() {
            const course     = $('#edit-batch-course').val();
            const session    = $('#edit-batch-session').val();
            const department = $('#edit-batch-department').val();
            const months     = [];

            $('.edit-batch-month-cb:checked').each(function() {
                months.push($(this).val());
            });

            if (!months.length) {
                $('.edit-batch-modal-result').html('<div class="alert alert-danger fze">Select at least one batch month.</div>');
                return;
            }

            const btn = $(this);
            btn.prop('disabled', true).html('<i class="bi bi-hourglass-split me-1"></i>Saving...');

            $.ajax({
                url: '{{ route("academics-add-batch") }}',
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    'batch-department': department,
                    'batch-course': course,
                    'batch-session': session,
                    'batch-months-for-form': JSON.stringify(months)
                },
                success: function(response) {
                    btn.prop('disabled', false).html('<i class="bi bi-save me-2"></i>Save Changes');
                    if (response.success) {
                        $('.edit-batch-modal-result').html('<div class="alert alert-success fze">' + response.message + '</div>');

                        const modalEl = document.getElementById('edit-batch-modal');
                        const modalInstance = bootstrap.Modal.getOrCreateInstance ? bootstrap.Modal.getOrCreateInstance(modalEl) : (bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl));

                        $(modalEl).one('hidden.bs.modal', function() {
                            if (typeof window.loadBatchScheduleTable === 'function') {
                                window.loadBatchScheduleTable();
                            }
                            if (typeof window.refreshBatchSessionOptions === 'function') {
                                window.refreshBatchSessionOptions();
                            }
                        });

                        modalInstance.hide();
                    } else {
                        $('.edit-batch-modal-result').html('<div class="alert alert-danger fze">' + (response.message || 'Failed to save.') + '</div>');
                    }
                },
                error: function(xhr) {
                    btn.prop('disabled', false).html('<i class="bi bi-save me-2"></i>Save Changes');
                    const msg = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'An error occurred.';
                    $('.edit-batch-modal-result').html('<div class="alert alert-danger fze">' + msg + '</div>');
                }
            });
        });

    // ========== INSTITUTE MARKSHEET APPROVAL FLOW (Per-Semester) ==========

    // Show a spinner row in a marksheet table tbody while the API fetch is in
    // progress (used by the pending/approved tabs of all three marksheet modules).
    function showMarksheetTableLoading(tbodySel, emptySel, colspan) {
        $(tbodySel).html('<tr><td colspan="' + colspan + '" class="text-center fze py-4"><div class="spinner-border spinner-border-sm text-primary me-2"></div><span class="text-muted">Loading marksheets...</span></td></tr>');
        $(emptySel).hide();
    }

    // Load pending semester marksheets
    function loadMarksheetPendingTable() {
        const institute = $('#marksheet-pending-institute-filter').val();
        const search = $('#marksheet-pending-search-input').val();

        showMarksheetTableLoading('#marksheet-pending-tbody', '#marksheet-pending-empty', 9);

        $.ajax({
            url: '{{ route("admin-marksheet-pending") }}',
            type: 'GET',
            data: { institute: institute, search: search, _t: Date.now() },
            success: function(response) {
                if (response.status === 200 && response.semesters && response.semesters.length > 0) {
                    let html = '';
                    response.semesters.forEach(function(sem, index) {
                        const fullName = sem.applicant_first_name + ' ' + sem.applicant_last_name;
                        const subAt = sem.submitted_at ? new Date(sem.submitted_at).toLocaleDateString('en-IN', { day: '2-digit', month: 'short', year: 'numeric' }) : '-';
                        html += '<tr>';
                        html += '<td class="text-center fze">' + (index + 1) + '</td>';
                        html += '<td class="fze">' + sem.enrollment_no + '</td>';
                        html += '<td class="fze">' + fullName + '</td>';
                        html += '<td class="fze"><span class="badge bg-info text-dark">' + sem.syllabus_year + '</span></td>';
                        html += '<td class="fze">' + sem.institute_name + '</td>';
                        html += '<td class="fze">' + sem.applicant_course + '</td>';
                        html += '<td class="fze">' + subAt + '</td>';
                        html += '<td class="fze">' + (sem.exam_held_date || '-') + '</td>';
                        html += '<td class="text-center">';
                        html += '<a href="{{ url("admin/institute-marksheet/semester/view") }}/' + sem.semester_id + '" target="_blank" class="btn btn-sm btn-info fze me-1" title="View Semester Marksheet"><i class="bi bi-eye"></i></a>';
                        html += '<button class="btn btn-sm btn-success fze me-1 approve-sem-btn" data-semester-id="' + sem.semester_id + '" title="Approve Semester"><i class="bi bi-check-circle"></i></button>';
                        html += '<button class="btn btn-sm btn-danger fze reject-sem-btn" data-semester-id="' + sem.semester_id + '" title="Reject Semester"><i class="bi bi-x-circle"></i></button>';
                        html += '</td></tr>';
                    });
                    $('#marksheet-pending-tbody').html(html);
                    $('#marksheet-pending-empty').hide();
                    paginateOldTables();
                } else {
                    $('#marksheet-pending-tbody').html('');
                    $('#marksheet-pending-empty').show();
                    paginateOldTables(); // destroy any stale DataTable so the custom empty state shows cleanly
                }
            },
            error: function() {
                $('#marksheet-pending-tbody').html('<tr><td colspan="9" class="text-center fze text-danger py-4"><i class="bi bi-exclamation-triangle me-2"></i>Failed to load pending marksheets.</td></tr>');
                $('#marksheet-pending-empty').hide();
            }
        });
    }

    // Load approved semester marksheets
    function loadMarksheetApprovedTable() {
        const institute = $('#marksheet-approved-institute-filter').val();
        const search = $('#marksheet-approved-search-input').val();
        const month = $('#marksheet-approved-month-filter').val();

        showMarksheetTableLoading('#marksheet-approved-tbody', '#marksheet-approved-empty', 8);

        $.ajax({
            url: '{{ route("admin-marksheet-approved") }}',
            type: 'GET',
            data: { institute: institute, search: search, month: month, _t: Date.now() },
            success: function(response) {
                if (response.status === 200 && response.semesters && response.semesters.length > 0) {
                    let html = '';
                    response.semesters.forEach(function(sem, index) {
                        const fullName = sem.applicant_first_name + ' ' + sem.applicant_last_name;
                        html += '<tr>';
                        html += '<td class="text-center fze">' + (index + 1) + '</td>';
                        html += '<td class="fze">' + sem.enrollment_no + '</td>';
                        html += '<td class="fze">' + fullName + '</td>';
                        html += '<td class="fze"><span class="badge bg-success">' + sem.syllabus_year + '</span></td>';
                        html += '<td class="fze">' + sem.institute_name + '</td>';
                        html += '<td class="fze">' + sem.applicant_course + '</td>';
                        html += '<td class="fze">' + (sem.exam_held_date || '-') + '</td>';
                        html += '<td class="text-center">';
                        html += '<a href="{{ url("admin/institute-marksheet/semester/view") }}/' + sem.semester_id + '" target="_blank" class="btn btn-sm btn-info fze" title="View Semester Marksheet"><i class="bi bi-eye"></i></a>';
                        html += '</td></tr>';
                    });
                    $('#marksheet-approved-tbody').html(html);
                    $('#marksheet-approved-empty').hide();
                    paginateOldTables();
                } else {
                    $('#marksheet-approved-tbody').html('');
                    $('#marksheet-approved-empty').show();
                    paginateOldTables(); // destroy any stale DataTable so the custom empty state shows cleanly
                }
            },
            error: function() {
                $('#marksheet-approved-tbody').html('<tr><td colspan="8" class="text-center fze text-danger py-4"><i class="bi bi-exclamation-triangle me-2"></i>Failed to load approved marksheets.</td></tr>');
                $('#marksheet-approved-empty').hide();
            }
        });
    }

    // Approve semester — open exam held selection modal
    $(document).on('click', '.approve-sem-btn', function() {
        const semesterId = $(this).data('semester-id');
        $('#approve-semester-id').val(semesterId);
        $('#approve-exam-held-select').html('<option value="">Loading exam held records...</option>');
        $('#approve-semester-modal-msg').html('');
        $('#approve-confirm-btn').prop('disabled', true);

        // Fetch exam held options
        $.ajax({
            url: '{{ url("admin/institute-marksheet/exam-held-options") }}/' + semesterId,
            type: 'GET',
            success: function(response) {
                if (response.status === 200 && response.records && response.records.length > 0) {
                    let opts = '<option value="">-- Select Exam Held --</option>';
                    response.records.forEach(function(r) {
                        opts += '<option value="' + r.id + '">';
                        opts += 'Exam: ' + r.exam_held;
                        if (r.date_of_publication) opts += ' | Pub: ' + r.date_of_publication;
                        if (r.date_of_issue) opts += ' | Issue: ' + r.date_of_issue;
                        opts += ' (Batch: ' + (r.batch || '-') + ')';
                        opts += '</option>';
                    });
                    $('#approve-exam-held-select').html(opts);
                    $('#approve-confirm-btn').prop('disabled', false);
                } else {
                    $('#approve-exam-held-select').html('<option value="">No Exam Held records found. Create one in Academics > Exam Held first.</option>');
                    $('#approve-confirm-btn').prop('disabled', true);
                }
            },
            error: function() {
                $('#approve-exam-held-select').html('<option value="">Error loading exam held records.</option>');
                $('#approve-semester-modal-msg').html('<div class="alert alert-danger fze">Failed to load exam held records.</div>');
            }
        });

        new bootstrap.Modal(document.getElementById('approveSemesterModal')).show();
    });

    // Confirm approve semester
    // Reject semester button click (opens modal)
    $(document).on('click', '.reject-sem-btn', function() {
        const semesterId = $(this).data('semester-id');
        $('#reject-semester-id').val(semesterId);
        $('#reject-semester-reason').val('');
        $('.reject-semester-modal-result').html('');
        $('#confirm-reject-sem-btn').data('context', 'new');
        new bootstrap.Modal(document.getElementById('rejectSemesterModal')).show();
    });

    // Approve semester — uses context-based routing (new by default, 'old' for old marksheets)
    $(document).on('click', '#approve-confirm-btn', function() {
        const semesterId = $('#approve-semester-id').val();
        const examHeldId = $('#approve-exam-held-select').val();
        const context = $(this).data('context') || 'new';

        if (!examHeldId) {
            $('#approve-semester-modal-msg').html('<div class="alert alert-warning fze">Please select an Exam Held record.</div>');
            return;
        }

        const btn = $(this);
        btn.prop('disabled', true).html('<i class="bi bi-hourglass-split me-1"></i> Processing...');

        const url = context === 'old'
            ? '{{ route("admin-old-marksheet-semester-approve") }}'
            : (context === '226'
                ? '{{ route("admin-226-marksheet-semester-approve") }}'
                : '{{ route("admin-marksheet-semester-approve") }}');

        $.ajax({
            url: url,
            type: 'POST',
            data: { _token: '{{ csrf_token() }}', semester_id: semesterId, exam_held_id: examHeldId },
            success: function(response) {
                btn.prop('disabled', false).html('<i class="bi bi-check-circle me-1"></i>Confirm Approval');
                if (response.status === 200) {
                    toastr.success(response.message, 'Success');
                    bootstrap.Modal.getInstance(document.getElementById('approveSemesterModal')).hide();
                    // Reload new, old and 22-26 tables
                    loadMarksheetPendingTable();
                    loadMarksheetApprovedTable();
                    loadOldMarksheetPendingTable();
                    loadOldMarksheetApprovedTable();
                    load226MarksheetPendingTable();
                    load226MarksheetApprovedTable();
                } else {
                    $('#approve-semester-modal-msg').html('<div class="alert alert-danger fze">' + response.message + '</div>');
                }
            },
            error: function(xhr) {
                btn.prop('disabled', false).html('<i class="bi bi-check-circle me-1"></i>Confirm Approval');
                const msg = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'Error approving semester';
                $('#approve-semester-modal-msg').html('<div class="alert alert-danger fze">' + msg + '</div>');
            }
        });
    });

    // Confirm reject semester — uses context-based routing
    $(document).on('click', '#confirm-reject-sem-btn', function() {
        const semesterId = $('#reject-semester-id').val();
        const reason = $('#reject-semester-reason').val();
        const context = $(this).data('context') || 'new';

        if (reason.length < 5) {
            $('.reject-semester-modal-result').html('<div class="alert alert-warning fze">Reason must be at least 5 characters.</div>');
            return;
        }

        const btn = $(this);
        btn.prop('disabled', true).html('<i class="bi bi-hourglass-split me-1"></i> Processing...');

        const url = context === 'old'
            ? '{{ route("admin-old-marksheet-semester-reject") }}'
            : (context === '226'
                ? '{{ route("admin-226-marksheet-semester-reject") }}'
                : '{{ route("admin-marksheet-semester-reject") }}');

        $.ajax({
            url: url,
            type: 'POST',
            data: { _token: '{{ csrf_token() }}', semester_id: semesterId, reason: reason },
            success: function(response) {
                btn.prop('disabled', false).html('<i class="bi bi-x-circle me-1"></i>Confirm Rejection');
                if (response.status === 200) {
                    toastr.success(response.message, 'Success');
                    bootstrap.Modal.getInstance(document.getElementById('rejectSemesterModal')).hide();
                    loadMarksheetPendingTable();
                    loadOldMarksheetPendingTable();
                    load226MarksheetPendingTable();
                } else {
                    $('.reject-semester-modal-result').html('<div class="alert alert-danger fze">' + response.message + '</div>');
                }
            },
            error: function(xhr) {
                btn.prop('disabled', false).html('<i class="bi bi-x-circle me-1"></i>Confirm Rejection');
                const msg = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'Error rejecting semester';
                $('.reject-semester-modal-result').html('<div class="alert alert-danger fze">' + msg + '</div>');
            }
        });
    });

    // Filter handlers for pending marksheets
    $(document).on('change keyup', '#marksheet-pending-institute-filter, #marksheet-pending-search-input', function() {
        loadMarksheetPendingTable();
    });

    // Filter handlers for approved marksheets
    $(document).on('change keyup', '#marksheet-approved-institute-filter, #marksheet-approved-search-input, #marksheet-approved-month-filter', function() {
        loadMarksheetApprovedTable();
    });

    // Filter handlers for certificate table
    $(document).on('change keyup', '#certificate-institute-filter, #certificate-search-input', function() {
        loadCertificateReadyTable();
    });

    // Nav click: certificate
    $(document).on('click', '.nav-institute-certificate', function() {
        loadCertificateReadyTable();
    });

    // Load certificate-ready students (all semesters approved)
    function loadCertificateReadyTable() {
        const institute = $('#certificate-institute-filter').val();
        const search = $('#certificate-search-input').val();

        $.ajax({
            url: '{{ route("admin-institute-certificate-ready") }}',
            type: 'GET',
            data: { institute: institute, search: search, _t: Date.now() },
            success: function(response) {
                if (response.status === 200 && response.students && response.students.length > 0) {
                    let html = '';
                    response.students.forEach(function(std, index) {
                        const fullName = std.first_name + ' ' + std.last_name;
                        const certExists = std.certificate_issued ? true : false;
                        html += '<tr>';
                        html += '<td class="text-center fze">' + (index + 1) + '</td>';
                        html += '<td class="fze">' + std.enrollment_no + '</td>';
                        html += '<td class="fze">' + fullName + '</td>';
                        html += '<td class="fze">' + std.institute_name + '</td>';
                        html += '<td class="fze">' + std.course + '</td>';
                        html += '<td class="fze text-center"><span class="badge bg-success">' + std.approved_count + '/' + std.total_semesters + '</span></td>';
                        html += '<td class="text-center">';
                        if (certExists) {
                            html += '<a href="{{ url("admin/institute-student-certificate") }}/' + std.enrollment_no + '" target="_blank" class="btn btn-sm btn-success fze" title="View Certificate"><i class="bi bi-file-earmark-medical me-1"></i>View</a>';
                        } else {
                            html += '<a href="{{ url("admin/institute-student-certificate") }}/' + std.enrollment_no + '" target="_blank" class="btn btn-sm btn-warning fze" title="Generate Certificate"><i class="bi bi-file-earmark-plus me-1"></i>Generate</a>';
                        }
                        html += '</td></tr>';
                    });
                    $('#certificate-tbody').html(html);
                    $('#certificate-empty').hide();
                } else {
                    $('#certificate-tbody').html('');
                    $('#certificate-empty').show();
                }
            }
        });
    }

    // Nav click: old student certificate (all course marksheets approved)
    $(document).on('click', '.nav-old-student-certificate', function() {
        loadOldStudentCertificateTable();
    });

    // Load old students whose every course marksheet is approved by admin
    function loadOldStudentCertificateTable() {
        const institute = $('#old-certificate-institute-filter').val();

        $.ajax({
            url: '{{ route("admin-old-student-certificate-ready") }}',
            type: 'GET',
            data: { institute: institute, _t: Date.now() },
            success: function(response) {
                if (response.status === 200 && response.students && response.students.length > 0) {
                    let html = '';
                    response.students.forEach(function(std, index) {
                        html += '<tr>';
                        html += '<td class="text-center fze">' + (index + 1) + '</td>';
                        html += '<td class="fze">' + std.enrollment_no + '</td>';
                        html += '<td class="fze text-capitalize">' + (std.student_name || '-') + '</td>';
                        html += '<td class="fze text-capitalize">' + (std.institute_name || '-') + '</td>';
                        html += '<td class="fze text-capitalize">' + (std.course || '-') + '</td>';
                        html += '<td class="fze text-center"><span class="badge bg-success">' + std.approved_count + '/' + std.total_semesters + '</span></td>';
                        html += '<td class="text-center">';
                        html += '<a href="{{ url("old-certificate") }}/' + std.enrollment_no + '" target="_blank" class="btn btn-sm btn-success fze" title="View Certificate"><i class="bi bi-file-earmark-medical me-1"></i>Certificate</a>';
                        html += '</td></tr>';
                    });
                    $('#old-certificate-tbody').html(html);
                    $('#old-certificate-empty').hide();
                    paginateOldTables();
                } else {
                    $('#old-certificate-tbody').html('');
                    $('#old-certificate-empty').show();
                    paginateOldTables(); // destroy any stale DataTable so the empty state shows cleanly
                }
            }
        });
    }

    $('#old-certificate-institute-filter').on('change', loadOldStudentCertificateTable);

    // Nav click: student 22-26 certificate (all course marksheets approved)
    $(document).on('click', '.nav-student-226-certificate', function() {
        load226StudentCertificateTable();
    });

    // Load 22-26 students whose every course marksheet is approved by admin
    function load226StudentCertificateTable() {
        const institute = $('#stu226-certificate-institute-filter').val();

        $.ajax({
            url: '{{ route("admin-226-student-certificate-ready") }}',
            type: 'GET',
            data: { institute: institute, _t: Date.now() },
            success: function(response) {
                if (response.status === 200 && response.students && response.students.length > 0) {
                    let html = '';
                    response.students.forEach(function(std, index) {
                        html += '<tr>';
                        html += '<td class="text-center fze">' + (index + 1) + '</td>';
                        html += '<td class="fze">' + std.enrollment_no + '</td>';
                        html += '<td class="fze text-capitalize">' + (std.student_name || '-') + '</td>';
                        html += '<td class="fze text-capitalize">' + (std.institute_name || '-') + '</td>';
                        html += '<td class="fze text-capitalize">' + (std.course || '-') + '</td>';
                        html += '<td class="fze text-center"><span class="badge bg-success">' + std.approved_count + '/' + std.total_semesters + '</span></td>';
                        html += '<td class="text-center">';
                        html += '<a href="{{ url("226-certificate") }}/' + std.enrollment_no + '" target="_blank" class="btn btn-sm btn-success fze" title="View Certificate"><i class="bi bi-file-earmark-medical me-1"></i>Certificate</a>';
                        html += '</td></tr>';
                    });
                    $('#stu226-certificate-tbody').html(html);
                    $('#stu226-certificate-empty').hide();
                    paginateOldTables();
                } else {
                    $('#stu226-certificate-tbody').html('');
                    $('#stu226-certificate-empty').show();
                    paginateOldTables(); // destroy any stale DataTable so the empty state shows cleanly
                }
            }
        });
    }

    $('#stu226-certificate-institute-filter').on('change', load226StudentCertificateTable);

    // Nav click: marksheet pending
    $(document).on('click', '.nav-institute-marksheet-pending', function() {
        loadMarksheetPendingTable();
    });

    // Load distinct months for admission approved filter
    function loadAdmissionApprovedMonths() {
        const institute = $('#admin-inst-approved-filter').val();
        $.get('{{ route("admin-institute-admissions-months") }}', { institute: institute }, function(resp) {
            if (resp.status === 200 && resp.months) {
                const $sel = $('#admin-inst-approved-month-filter');
                const currentVal = $sel.val();
                $sel.find('option[value!=""][value!="all"]').remove();
                resp.months.forEach(function(m) {
                    $sel.append('<option value="' + m.value + '">' + m.label + '</option>');
                });
                $sel.val(currentVal);
            }
        });
    }

    // Load distinct months for marksheet approved filter
    function loadMarksheetApprovedMonths() {
        $.get('{{ route("admin-marksheet-approved-months") }}', function(resp) {
            if (resp.status === 200 && resp.months) {
                const $sel = $('#marksheet-approved-month-filter');
                const currentVal = $sel.val();
                $sel.find('option[value!=""][value!="all"]').remove();
                resp.months.forEach(function(m) {
                    $sel.append('<option value="' + m.value + '">' + m.label + '</option>');
                });
                $sel.val(currentVal);
            }
        });
    }

    // Nav click: marksheet approved — also load month options
    $(document).on('click', '.nav-institute-marksheet-approved', function() {
        loadMarksheetApprovedMonths();
        loadMarksheetApprovedTable();
    });

    // Nav click: institute admission
    $(document).on('click', '.nav-institute-admission-pending', function() {
        window.loadAdminInstPending();
    });

    $(document).on('click', '.nav-institute-admission-approved', function() {
        loadAdmissionApprovedMonths();
        window.loadAdminInstApproved();
    });

    $(document).on('click', '.nav-institute-admission-rejected', function() {
        window.loadAdminInstRejected();
    });

    // Nav click: old student admission (in old students submenu)
    $(document).on('click', '.nav-old-student-admission-pending', function() {
        window.loadOldInstPending();
    });

    $(document).on('click', '.nav-old-student-admission-approved', function() {
        window.loadOldInstApproved();
    });

    $(document).on('click', '.nav-old-student-admission-rejected', function() {
        window.loadOldInstRejected();
    });

    // ═══════════════════════════════════════════════════════════════
    // ONLINE STUDENT ADMISSION (Pending / Approved / Rejected)
    // ═══════════════════════════════════════════════════════════════
    window.loadOnlinePending = function() {
        var institute = $('#online-pending-filter').val();
        var search = $('#online-pending-search').val();
        $.get('{{ route("fetch-online-student-admissions") }}', {
            institute: institute, search: search, status: 'pending', _t: Date.now()
        }, function(data) {
            if (!data.length) {
                $('#online-pending-tbody').html('<tr><td colspan="7" class="text-center fze text-muted py-3">No pending applications.</td></tr>');
                return;
            }
            var html = '';
            data.forEach(function(s, i) {
                html += '<tr>';
                html += '<td class="fze">' + (i+1) + '</td>';
                html += '<td class="fze">' + s.application_no + '</td>';
                html += '<td class="fze text-capitalize">' + s.name + '</td>';
                html += '<td class="fze text-capitalize">' + (s.institute_name || '<span class="badge bg-secondary">No Institute</span>') + '</td>';
                html += '<td class="fze text-capitalize">' + (s.course || '') + '</td>';
                html += '<td class="fze">' + (s.session || '-') + '</td>';
                html += '<td class="text-center">';
                html += '<button class="btn btn-sm btn-info fze me-1 online-view-btn" data-id="' + s.application_no + '" data-name="' + (s.name || '') + '" data-father="' + (s.father_name || '') + '" data-mother="' + (s.mother_name || '') + '" data-mobile="' + (s.mobile_no || '') + '" data-email="' + (s.email_id || '') + '" data-aadhaar="' + (s.aadhaar || '') + '" data-dob="' + (s.dob || '') + '" data-gender="' + (s.gender || '') + '" data-caste="' + (s.caste || '') + '" data-religion="' + (s.religion || '') + '" data-blood="' + (s.bg || '') + '" data-physical="' + (s.physical_status || '') + '" data-department="' + (s.department || '') + '" data-course="' + (s.course || '') + '" data-session="' + (s.session || '') + '" data-batch="' + (s.batch || '') + '" data-year="' + (s.year || '') + '" data-institute="' + (s.institute_name || '') + '" data-address="' + (s.district || '') + ', ' + (s.city || '') + ', ' + (s.state || '') + ' - ' + (s.zip || '') + '" data-profile="' + (s.profile || '') + '" data-aadhaar-doc="' + (s.aadhaar_doc || '') + '" data-signature="' + (s.signature || '') + '" data-payment-status="' + (s.payment_status || '') + '" data-payment-mode="' + (s.payment_mode || '') + '" data-payment-txid="' + (s.payment_transaction_id || '') + '" data-payment-doc="' + (s.payment_document || '') + '" title="View Details"><i class="bi bi-eye"></i></button>';
                html += '<button class="btn btn-sm btn-success fze me-1 online-approved-btn" data-id="' + s.application_no + '"><i class="fa-solid fa-check"></i> Approve</button>';
                html += '<button class="btn btn-sm btn-warning fze me-1 online-reject-btn" data-id="' + s.application_no + '" data-bs-toggle="modal" data-bs-target="#reject-online-studentmodal"><i class="fa-solid fa-xmark"></i> Reject</button>';
                html += '<button class="btn btn-sm btn-danger fze online-delete-btn" data-id="' + s.application_no + '"><i class="fa-solid fa-trash"></i></button>';
                html += '</td></tr>';
            });
            $('#online-pending-tbody').html(html);
        }).fail(function() {
            $('#online-pending-tbody').html('<tr><td colspan="7" class="text-center text-danger fze">Failed to load.</td></tr>');
        });
    };

    window.loadOnlineApproved = function() {
        var institute = $('#online-approved-filter').val();
        var search = $('#online-approved-search').val();
        $.get('{{ route("fetch-online-student-admissions") }}', {
            institute: institute, search: search, status: 'approved', _t: Date.now()
        }, function(data) {
            if (!data.length) {
                $('#online-approved-tbody').html('<tr><td colspan="8" class="text-center fze text-muted py-3">No approved applications.</td></tr>');
                return;
            }
            var html = '';
            data.forEach(function(s, i) {
                var photoSrc = s.profile ? '/storage/' + s.profile : '';
                html += '<tr>';
                html += '<td class="fze">' + (i+1) + '</td>';
                html += '<td class="fze">' + s.application_no + '</td>';
                html += '<td class="fze">';
                if (s.enrollment_no) {
                    html += s.enrollment_no;
                } else {
                    html += '<div class="input-group input-group-sm"><input type="text" class="form-control shadow-none fze online-enrollment-input" data-id="' + s.application_no + '" placeholder="Enter enrollment"><button class="btn btn-sm btn-success border-0 online-save-enrollment" data-id="' + s.application_no + '"><i class="bi bi-check"></i></button></div>';
                }
                html += '</td>';
                html += '<td class="fze text-capitalize">' + s.name + '</td>';
                html += '<td class="fze text-capitalize">' + (s.institute_name || '<span class="badge bg-secondary">No Institute</span>') + '</td>';
                html += '<td class="fze text-capitalize">' + (s.course || '') + '</td>';
                html += '<td class="fze">' + (s.session || '-') + '</td>';
                html += '<td class="text-center">';
                html += '<button class="btn btn-sm btn-info fze me-1 online-view-btn" data-id="' + s.application_no + '" data-name="' + (s.name || '') + '" data-father="' + (s.father_name || '') + '" data-mother="' + (s.mother_name || '') + '" data-mobile="' + (s.mobile_no || '') + '" data-email="' + (s.email_id || '') + '" data-aadhaar="' + (s.aadhaar || '') + '" data-dob="' + (s.dob || '') + '" data-gender="' + (s.gender || '') + '" data-caste="' + (s.caste || '') + '" data-religion="' + (s.religion || '') + '" data-blood="' + (s.bg || '') + '" data-physical="' + (s.physical_status || '') + '" data-department="' + (s.department || '') + '" data-course="' + (s.course || '') + '" data-session="' + (s.session || '') + '" data-batch="' + (s.batch || '') + '" data-year="' + (s.year || '') + '" data-institute="' + (s.institute_name || '') + '" data-address="' + (s.district || '') + ', ' + (s.city || '') + ', ' + (s.state || '') + ' - ' + (s.zip || '') + '" data-profile="' + (s.profile || '') + '" data-aadhaar-doc="' + (s.aadhaar_doc || '') + '" data-signature="' + (s.signature || '') + '" data-payment-status="' + (s.payment_status || '') + '" data-payment-mode="' + (s.payment_mode || '') + '" data-payment-txid="' + (s.payment_transaction_id || '') + '" data-payment-doc="' + (s.payment_document || '') + '" title="View Details"><i class="bi bi-eye"></i></button>';
                if (s.enrollment_no) {
                    html += '<a href="/admin/id-card/' + s.enrollment_no + '" target="_blank" class="btn btn-sm btn-outline-primary fze me-1" title="ID Card"><i class="bi bi-person-vcard"></i></a>';
                }
                html += '<a href="javascript:void(0)" data-id="' + s.application_no + '" data-bs-toggle="tooltip" data-bs-placement="left" data-bs-title="Delete" class="btn btn-sm btn-outline-danger fze online-delete-btn"><i class="fa-solid fa-trash"></i></a>';
                html += '</td></tr>';
            });
            $('#online-approved-tbody').html(html);
        }).fail(function() {
            $('#online-approved-tbody').html('<tr><td colspan="8" class="text-center text-danger fze">Failed to load.</td></tr>');
        });
    };

    window.loadOnlineRejected = function() {
        var institute = $('#online-rejected-filter').val();
        var search = $('#online-rejected-search').val();
        $.get('{{ route("fetch-online-student-admissions") }}', {
            institute: institute, search: search, status: 'rejected', _t: Date.now()
        }, function(data) {
            if (!data.length) {
                $('#online-rejected-tbody').html('<tr><td colspan="7" class="text-center fze text-muted py-3">No rejected applications.</td></tr>');
                return;
            }
            var html = '';
            data.forEach(function(s, i) {
                html += '<tr>';
                html += '<td class="fze">' + (i+1) + '</td>';
                html += '<td class="fze">' + s.application_no + '</td>';
                html += '<td class="fze text-capitalize">' + s.name + '</td>';
                html += '<td class="fze text-capitalize">' + (s.institute_name || '<span class="badge bg-secondary">No Institute</span>') + '</td>';
                html += '<td class="fze text-capitalize">' + (s.course || '') + '</td>';
                html += '<td class="fze">' + (s.session || '-') + '</td>';
                html += '<td class="fze">' + (s.rejected_reason || '-') + '</td>';
                html += '</tr>';
            });
            $('#online-rejected-tbody').html(html);
        }).fail(function() {
            $('#online-rejected-tbody').html('<tr><td colspan="7" class="text-center text-danger fze">Failed to load.</td></tr>');
        });
    };

    // Nav click handlers for online student sections
    $(document).on('click', '.nav-online-admission-pending', function() {
        window.loadOnlinePending();
    });
    $(document).on('click', '.nav-online-admission-approved', function() {
        window.loadOnlineApproved();
    });
    $(document).on('click', '.nav-online-admission-rejected', function() {
        window.loadOnlineRejected();
    });

    // Filter/search handlers
    $('#online-pending-filter, #online-pending-search').on('input change', window.loadOnlinePending);
    $('#online-approved-filter, #online-approved-search').on('input change', window.loadOnlineApproved);
    $('#online-rejected-filter, #online-rejected-search').on('input change', window.loadOnlineRejected);

    // View online student details
    $(document).on('click', '.online-view-btn', function() {
        var d = $(this).data();
        $('#online-view-name').text(d.name || '—');
        $('#online-view-father').text(d.father || '—');
        $('#online-view-mother').text(d.mother || '—');
        $('#online-view-dob').text(d.dob || '—');
        $('#online-view-gender').text(d.gender || '—');
        $('#online-view-caste').text(d.caste || '—');
        $('#online-view-religion').text(d.religion || '—');
        $('#online-view-blood').text(d.blood || '—');
        $('#online-view-mobile').text(d.mobile || '—');
        $('#online-view-email').text(d.email || '—');
        $('#online-view-aadhaar').text(d.aadhaar || '—');
        $('#online-view-address').text(d.address || '—');
        $('#online-view-department').text(d.department || '—');
        $('#online-view-course').text(d.course || '—');
        $('#online-view-session').text(d.session || '—');
        $('#online-view-batch').text(d.batch || '—');
        $('#online-view-year').text(d.year || '—');
        $('#online-view-institute').text(d.institute || '—');
        // Payment info
        var payStatus = d.paymentStatus || 'not submitted';
        var payColor = payStatus === 'submitted' ? '#28a745' : '#dc3545';
        $('#online-view-payment-status').text(payStatus).css('color', payColor).css('font-weight', 'bold');
        $('#online-view-payment-mode').text(d.paymentMode || '—');
        $('#online-view-payment-txid').text(d.paymentTxid || '—');
        if (d.paymentDoc) {
            $('#online-view-payment-doc-link').attr('href', '/storage/' + d.paymentDoc).show();
        } else {
            $('#online-view-payment-doc-link').hide();
        }
        // Profile image
        if (d.profile) {
            $('#online-view-profile-img').attr('src', '/storage/' + d.profile).show();
        } else {
            $('#online-view-profile-img').hide();
        }
        if (d.aadhaarDoc) {
            $('#online-view-aadhaar-link').attr('href', '/storage/' + d.aadhaarDoc).show();
        } else {
            $('#online-view-aadhaar-link').hide();
        }
        if (d.signature) {
            $('#online-view-signature-link').attr('href', '/storage/' + d.signature).show();
        } else {
            $('#online-view-signature-link').hide();
        }
        $('#onlineViewModal').modal('show');
    });

    // Approve online student
    $(document).on('click', '.online-approved-btn', function() {
        var btn = $(this);
        var id = btn.data('id');
        $.post({
            url: '{{ route("approved-online-admission") }}',
            data: { id: id, _token: '{{ csrf_token() }}' },
            success: function(response) {
                if (response.status == 200) {
                    $('.result-online-pending').html('<div class="alert alert-success fze alert-dismissible fade show"><strong>' + response.message + '</strong><button type="button" class="btn-close shadow-none" data-bs-dismiss="alert"></button></div>');
                    showLiveToast('success', 'Approved', response.message);
                    window.loadOnlinePending();
                    window.loadOnlineApproved();
                    setTimeout(function() { $('.result-online-pending .alert').alert('close'); }, 3000);
                } else {
                    var msg = response.message || 'Something went wrong.';
                    if (response.status === 'insufficient_wallet') msg = response.message;
                    showLiveToast('danger', 'Error', msg);
                    $('.result-online-pending').html('<div class="alert alert-danger fze alert-dismissible fade show"><strong>' + msg + '</strong><button type="button" class="btn-close shadow-none" data-bs-dismiss="alert"></button></div>');
                }
            },
            error: function(xhr) {
                var msg = 'Something went wrong. Please try again.';
                try { msg = xhr.responseJSON.message || msg; } catch(e) {}
                showLiveToast('danger', 'Error', msg);
                $('.result-online-pending').html('<div class="alert alert-danger fze alert-dismissible fade show"><strong>' + msg + '</strong><button type="button" class="btn-close shadow-none" data-bs-dismiss="alert"></button></div>');
            }
        });
    });

    // Reject online student
    $(document).on('click', '.online-reject-btn', function() {
        var id = $(this).data('id');
        $(document).find('#student-online-id').val(id);
    });

    $('#reject-online-studentmodal .save-online-reject-reason').off('click').on('click', function() {
        var val = $('#reject-online-studentmodal #reject-online-studentreason').val();
        var id = $('#reject-online-studentmodal #student-online-id').val();
        $.ajax({
            url: '{{ route("reject-online-admission") }}',
            method: 'POST',
            data: { id: id, val: val, _token: '{{ csrf_token() }}' },
            success: function(response) {
                if (response.status === 200) {
                    $('.result-online-pending').html('<div class="alert alert-success fze alert-dismissible fade show"><strong>' + response.message + '</strong><button type="button" class="btn-close shadow-none" data-bs-dismiss="alert"></button></div>');
                    $('#reject-online-studentmodal').modal('hide');
                    showLiveToast('success', 'Rejected', response.message);
                    window.loadOnlinePending();
                    window.loadOnlineRejected();
                }
            },
            error: function(xhr) {
                try {
                    var response = JSON.parse(xhr.responseText);
                    showLiveToast('danger', 'Error', response.message || response.error);
                } catch(e) {
                    showLiveToast('danger', 'Error', 'Unexpected error occurred');
                }
            }
        });
    });

    // Delete online student
    $(document).on('click', '.online-delete-btn', function() {
        var id = $(this).data('id');
        if (!confirm('Are you sure you want to delete this application?')) return;
        $.post({
            url: '{{ route("delete-online-admission") }}',
            data: { id: id, _token: '{{ csrf_token() }}' },
            success: function(response) {
                if (response.status == 200) {
                    showLiveToast('success', 'Deleted', response.message);
                    window.loadOnlinePending();
                    window.loadOnlineApproved();
                    window.loadOnlineRejected();
                }
            }
        });
    });

    // Save enrollment number for no-institute approved students
    $(document).on('click', '.online-save-enrollment', function() {
        var appNo = $(this).data('id');
        var input = $(document).find('.online-enrollment-input[data-id="' + appNo + '"]');
        var enrollmentNo = input.val();
        if (!enrollmentNo || enrollmentNo.trim().length < 3) {
            showLiveToast('danger', 'Error', 'Please enter a valid enrollment number.');
            return;
        }
        $.post({
            url: '{{ route("save-online-enrollment") }}',
            data: { application_no: appNo, enrollment_no: enrollmentNo, _token: '{{ csrf_token() }}' },
            success: function(response) {
                if (response.status == 200) {
                    showLiveToast('success', 'Saved', response.message);
                    window.loadOnlineApproved();
                } else {
                    showLiveToast('danger', 'Error', response.message);
                }
            },
            error: function(xhr) {
                var msg = 'Something went wrong.';
                try { msg = xhr.responseJSON.message || msg; } catch(e) {}
                showLiveToast('danger', 'Error', msg);
            }
        });
    });

        // ─── CAREER PATH CRUD ──────────────────────────────────────────
        $('#career-path-content-view-data-form').on('submit', function(e) {
            e.preventDefault();
            $('#career-path-content').val(careerPathQuill.root.innerHTML);
            let formData = new FormData(this);
            const Title = $(this).find('#career-path-title').val();
            const Content = $(this).find('#career-path-content').val();
            if (Title == '' || Content == '') {
                $(this).find('.career-path-content-view-data-form-result').html('<div class="alert alert-danger alert-dismissible fade show text-center fze" role="alert"><i class="bi bi-exclamation-triangle me-3"></i><strong>Title and content are required!</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                return;
            }
            $.post({
                url: "{{ route('create-career-path-content') }}",
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.status == 'success') {
                        $('#career-path-content-view-data-form').find('.career-path-content-view-data-form-result').html('<div class="alert alert-success alert-dismissible fade show text-center fze" role="alert"><strong><i class="bi bi-emoji-smile me-3"></i>' + response.message + '</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                        fetchCareerPathsContent();
                        $('#career-path-content-view-data-form')[0].reset();
                        careerPathQuill.root.innerHTML = '';
                    }
                },
                error: function(xhr) {
                    let errors = (xhr.responseJSON && xhr.responseJSON.errors) ? Object.values(xhr.responseJSON.errors).flat().join('<br>') : (xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'An error occurred.');
                    $('#career-path-content-view-data-form').find('.career-path-content-view-data-form-result').html('<div class="alert alert-info alert-dismissible fade show text-center fze" role="alert"><strong><i class="bi bi-emoji-frown me-3"></i>' + errors + '</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                }
            });
        });

        // Toggle visibility on frontend
        $(document).on('change', '.career-path-toggle-visibility', function() {
            const id = $(this).data('id');
            const isChecked = $(this).is(':checked');
            $.ajax({
                url: '{{ route("toggle-career-path-visibility") }}',
                type: 'POST',
                data: { _token: '{{ csrf_token() }}', id: id, is_visible: isChecked ? 1 : 0 },
                success: function(response) {
                    if (response.status == 'success') {
                        $('.show-career-path-content-view-data').html('<div class="alert alert-success fze text-center alert-dismissible fade show" role="alert"><strong>' + response.message + '</strong><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>');
                        fetchCareerPathsContent();
                    }
                },
                error: function() {
                    alert('Failed to update visibility.');
                    fetchCareerPathsContent();
                }
            });
        });

        function fetchCareerPathsContent() {
            $.get('{{ route("fetch-career-path-content") }}', (response) => {
                const content = response.length ? response.map((item, index) => {
                    const deleteUrl = '{{ route("delete-career-path-content", ":id") }}'.replace(':id', item.id);
                    const checked = item.is_visible ? 'checked' : '';
                    return '<tr><th scope="row" class="text-capitalize fze col-md-1 text-center" style="color: #7a0202 !important;">' + (index+1) + '</th><td class="text-capitalize fze col-md-3 text-truncate" style="color: #7a0202 !important; max-width: 100px;">' + item.title + '</td><td class="fze col-md-2 text-truncate" style="color: #7a0202 !important; max-width: 100px;">' + (item.content ? '✓ has content' : '—') + '</td><td class="text-capitalize fze col-md-2 text-center" style="color: #7a0202 !important;"><div class="form-check form-switch d-flex justify-content-center"><input class="form-check-input career-path-toggle-visibility" type="checkbox" data-id="' + item.id + '" ' + checked + '></div></td><td class="text-capitalize fze col-md-2" style="color: #7a0202 !important;"><div class="d-flex justify-content-center align-items-center"><button class="btn web-btn-2 fze me-2 update-career-path-tr" data-id="' + item.id + '" type="button" data-bs-toggle="modal" data-bs-target="#update-career-path-modal"><i class="bi bi-pencil-square"></i></button><form action="' + deleteUrl + '" method="POST" class="career-path-delete me-2">@csrf @method('DELETE')<button class="btn web-btn-3 fze" type="submit"><i class="bi bi-trash"></i></button></form></div></td></tr>';
                }).join('') : '<p>No content found.</p>';
                $('#career-path-content-view-data-table tbody').html(content);
            }).fail(function() { alert('An error occurred while fetching career path data.'); });
        }

        $(document).on('submit', '.career-path-delete', function(e) {
            e.preventDefault();
            let form = $(this);
            let url = form.attr('action');
            $.ajax({
                url: url, type: "DELETE", data: form.serialize(),
                success: function(response) {
                    $('.show-career-path-content-view-data').html('<div class="alert alert-danger fze text-center alert-dismissible fade show" role="alert"><strong>' + response.message + '</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                    fetchCareerPathsContent();
                },
                error: function(response) { $('.show-career-path-content-view-data').html('<div class="alert alert-danger fze text-center alert-dismissible fade show" role="alert"><strong>Error deleting.</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>'); }
            });
        });

        $(document).on('click', '.update-career-path-tr', function() {
            const id = $(this).data('id');
            $('#update-career-path-modal').data('id', id);
            $.get('{{ route("fetch-career-path-content") }}', function(response) {
                const item = response.find(function(c) { return c.id == id; });
                if (item) {
                    $('#update-career-path-title').val(item.title || '');
                    if (updateCareerPathQuill) { updateCareerPathQuill.root.innerHTML = item.content || ''; }
                }
            });
        });

        $('#update-career-path-modal-form').on('submit', function(e) {
            e.preventDefault();
            $('#update-career-path-content').val(updateCareerPathQuill.root.innerHTML);
            let formData = new FormData(this);
            const itemId = $('#update-career-path-modal').data('id');
            $.ajax({
                url: "{{ route('update-career-path-content', ['id' => '__ID__']) }}".replace('__ID__', itemId),
                method: 'POST', data: formData, processData: false, contentType: false,
                success: function(response) {
                    if (response.status == 'success') {
                        $('#update-career-path-modal').find('.update-career-path-modal-result').html('<div class="alert alert-success alert-dismissible fade show text-center fze" role="alert"><strong><i class="bi bi-emoji-smile me-3"></i>' + response.message + '</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                        fetchCareerPathsContent();
                        $('#update-career-path-modal-form')[0].reset();
                        setTimeout(function() { $('#update-career-path-modal .btn-close').click(); }, 2000);
                    }
                },
                error: function(xhr) {
                    let errors = (xhr.responseJSON && xhr.responseJSON.errors) ? Object.values(xhr.responseJSON.errors).flat().join('<br>') : (xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'An error occurred.');
                    $('#update-career-path-modal').find('.update-career-path-modal-result').html('<div class="alert alert-info alert-dismissible fade show text-center fze" role="alert"><strong><i class="bi bi-emoji-frown me-3"></i>' + errors + '</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                    setTimeout(function() { $('#update-career-path-modal .btn-close').click(); }, 2000);
                }
            });
        });

        // ─── AHA EDGE IMAGE UPLOAD ──────────────────────────────────
        $('#aha-edge-image-form').on('submit', function(e) {
            e.preventDefault();
            let formData = new FormData(this);
            const imgFile = $(this).find('#aha-edge-image-input')[0].files[0];
            if (!imgFile) {
                $(this).find('.aha-edge-image-form-result').html('<div class="alert alert-danger alert-dismissible fade show text-center fze" role="alert"><i class="bi bi-exclamation-triangle me-3"></i><strong>Please select an image!</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                return;
            }
            // Validate image dimensions (must be <= 150x180 px as displayed on frontend)
            const ahaImg = new Image();
            ahaImg.onload = function() {
                if (ahaImg.width > 150 || ahaImg.height > 180) {
                    $('#aha-edge-image-form').find('.aha-edge-image-form-result').html('<div class="alert alert-danger alert-dismissible fade show text-center fze" role="alert"><i class="bi bi-dash-circle me-3"></i><strong>Image dimensions must be 150x180 px or smaller! Selected image is ' + ahaImg.width + 'x' + ahaImg.height + ' px.</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                    return;
                }
                submitAhaEdgeImage(formData);
            };
            ahaImg.onerror = function() {
                $('#aha-edge-image-form').find('.aha-edge-image-form-result').html('<div class="alert alert-danger alert-dismissible fade show text-center fze" role="alert"><i class="bi bi-dash-circle me-3"></i><strong>Invalid image file!</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
            };
            ahaImg.src = URL.createObjectURL(imgFile);
        });

        function submitAhaEdgeImage(formData) {
            $.post({
                url: "{{ route('update-aha-edge-image') }}",
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.status == 'success') {
                        $('#aha-edge-image-form').find('.aha-edge-image-form-result').html('<div class="alert alert-success alert-dismissible fade show text-center fze" role="alert"><strong><i class="bi bi-emoji-smile me-3"></i>' + response.message + '</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                        $('#aha-edge-image-preview').html('<img src="' + response.image_url + '" style="max-height:150px;" class="rounded shadow-sm">');
                        $('#aha-edge-image-form')[0].reset();
                    }
                },
                error: function(xhr) {
                    let errors = (xhr.responseJSON && xhr.responseJSON.errors) ? Object.values(xhr.responseJSON.errors).flat().join('<br>') : (xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'An error occurred.');
                    $('#aha-edge-image-form').find('.aha-edge-image-form-result').html('<div class="alert alert-info alert-dismissible fade show text-center fze" role="alert"><strong><i class="bi bi-emoji-frown me-3"></i>' + errors + '</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                }
            });
        }

        // Load existing AHA Edge image preview on nav click
        $(document).on('click', '.nav-aha-edge-content', function() {
            $.get('{{ route("fetch-landing-content") }}', function(response) {
                if (response.length && response[0].aha_edge_image) {
                    $('#aha-edge-image-preview').html('<img src="{{ asset("storage") }}/' + response[0].aha_edge_image + '" style="max-height:150px;" class="rounded shadow-sm">');
                }
            });
        });

        // ─── AHA EDGE CRUD ──────────────────────────────────────────
        $('#aha-edge-content-view-data-form').on('submit', function(e) {
            e.preventDefault();
            $('#aha-edge-content').val(ahaEdgeQuill.root.innerHTML);
            let formData = new FormData(this);
            const Title = $(this).find('#aha-edge-title').val();
            const Content = $(this).find('#aha-edge-content').val();
            if (Title == '' || Content == '') {
                $(this).find('.aha-edge-content-view-data-form-result').html('<div class="alert alert-danger alert-dismissible fade show text-center fze" role="alert"><i class="bi bi-exclamation-triangle me-3"></i><strong>Title and content are required!</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                return;
            }
            $.post({
                url: "{{ route('create-aha-edge-content') }}",
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.status == 'success') {
                        $('#aha-edge-content-view-data-form').find('.aha-edge-content-view-data-form-result').html('<div class="alert alert-success alert-dismissible fade show text-center fze" role="alert"><strong><i class="bi bi-emoji-smile me-3"></i>' + response.message + '</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                        fetchAhaEdgeContent();
                        $('#aha-edge-content-view-data-form')[0].reset();
                        ahaEdgeQuill.root.innerHTML = '';
                    }
                },
                error: function(xhr) {
                    let errors = (xhr.responseJSON && xhr.responseJSON.errors) ? Object.values(xhr.responseJSON.errors).flat().join('<br>') : (xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'An error occurred.');
                    $('#aha-edge-content-view-data-form').find('.aha-edge-content-view-data-form-result').html('<div class="alert alert-info alert-dismissible fade show text-center fze" role="alert"><strong><i class="bi bi-emoji-frown me-3"></i>' + errors + '</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                }
            });
        });

        // Toggle visibility on frontend
        $(document).on('change', '.aha-edge-toggle-visibility', function() {
            const id = $(this).data('id');
            const isChecked = $(this).is(':checked');
            $.ajax({
                url: '{{ route("toggle-aha-edge-visibility") }}',
                type: 'POST',
                data: { _token: '{{ csrf_token() }}', id: id, is_visible: isChecked ? 1 : 0 },
                success: function(response) {
                    if (response.status == 'success') {
                        $('.show-aha-edge-content-view-data').html('<div class="alert alert-success fze text-center alert-dismissible fade show" role="alert"><strong>' + response.message + '</strong><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>');
                        fetchAhaEdgeContent();
                    }
                },
                error: function() {
                    alert('Failed to update visibility.');
                    fetchAhaEdgeContent();
                }
            });
        });

        function fetchAhaEdgeContent() {
            $.get('{{ route("fetch-aha-edge-content") }}', (response) => {
                const content = response.length ? response.map((item, index) => {
                    const deleteUrl = '{{ route("delete-aha-edge-content", ":id") }}'.replace(':id', item.id);
                    const checked = item.is_visible ? 'checked' : '';
                    return '<tr><th scope="row" class="text-capitalize fze col-md-1 text-center" style="color: #7a0202 !important;">' + (index+1) + '</th><td class="text-capitalize fze col-md-3 text-truncate" style="color: #7a0202 !important; max-width: 100px;">' + item.title + '</td><td class="fze col-md-2 text-truncate" style="color: #7a0202 !important; max-width: 100px;">' + (item.content ? '✓ has content' : '—') + '</td><td class="text-capitalize fze col-md-2 text-center" style="color: #7a0202 !important;"><div class="form-check form-switch d-flex justify-content-center"><input class="form-check-input aha-edge-toggle-visibility" type="checkbox" data-id="' + item.id + '" ' + checked + '></div></td><td class="text-capitalize fze col-md-2" style="color: #7a0202 !important;"><div class="d-flex justify-content-center align-items-center"><button class="btn web-btn-2 fze me-2 update-aha-edge-tr" data-id="' + item.id + '" type="button" data-bs-toggle="modal" data-bs-target="#update-aha-edge-modal"><i class="bi bi-pencil-square"></i></button><form action="' + deleteUrl + '" method="POST" class="aha-edge-delete me-2">@csrf @method('DELETE')<button class="btn web-btn-3 fze" type="submit"><i class="bi bi-trash"></i></button></form></div></td></tr>';
                }).join('') : '<p>No content found.</p>';
                $('#aha-edge-content-view-data-table tbody').html(content);
            }).fail(function() { alert('An error occurred while fetching AHA Edge data.'); });
        }

        // ─── ADMIN INFO CRUD ──────────────────────────────────────────

        // Load admin info data into form
        function loadAdminInfo() {
            $.get('{{ route("fetch-admin-info") }}', (response) => {
                if (response && response.id) {
                    $('#admin-info-address').val(response.address || '');
                    $('#admin-info-phone').val(response.phone || '');
                    $('#admin-info-email').val(response.email || '');
                    $('#admin-info-website').val(response.website || '');
                    $('#admin-info-emergency').val(response.emergency_contact || '');
                    $('#admin-info-facebook').val(response.facebook || '');
                    $('#admin-info-twitter').val(response.twitter || '');
                    $('#admin-info-instagram').val(response.instagram || '');
                    $('#admin-info-linkedin').val(response.linkedin || '');
                    $('#admin-info-youtube').val(response.youtube || '');
                    $('#admin-info-thread').val(response.thread || '');
                    $('#admin-info-toggle').prop('checked', response.is_active == 1);
                    // Show preview
                    let previewHtml = '<div class="row">';
                    previewHtml += '<div class="col-md-6"><strong class="fze">Address:</strong><p class="fze text-muted mb-2">' + (response.address || '—') + '</p></div>';
                    previewHtml += '<div class="col-md-3"><strong class="fze">Phone:</strong><p class="fze text-muted mb-2">' + (response.phone || '—') + '</p></div>';
                    previewHtml += '<div class="col-md-3"><strong class="fze">Email:</strong><p class="fze text-muted mb-2">' + (response.email || '—') + '</p></div>';
                    previewHtml += '<div class="col-md-3"><strong class="fze">Website:</strong><p class="fze text-muted mb-2">' + (response.website || '—') + '</p></div>';
                    previewHtml += '<div class="col-md-3"><strong class="fze">Emergency:</strong><p class="fze text-muted mb-2">' + (response.emergency_contact || '—') + '</p></div>';
                    previewHtml += '<div class="col-12"><strong class="fze">Social:</strong><p class="fze text-muted mb-0">';
                    const socials = [];
                    if (response.facebook) socials.push('<a href="' + response.facebook + '" target="_blank"><i class="bi bi-facebook me-2"></i>Facebook</a>');
                    if (response.twitter) socials.push('<a href="' + response.twitter + '" target="_blank"><i class="bi bi-twitter-x me-2"></i>Twitter</a>');
                    if (response.instagram) socials.push('<a href="' + response.instagram + '" target="_blank"><i class="bi bi-instagram me-2"></i>Instagram</a>');
                    if (response.linkedin) socials.push('<a href="' + response.linkedin + '" target="_blank"><i class="bi bi-linkedin me-2"></i>LinkedIn</a>');
                    if (response.youtube) socials.push('<a href="' + response.youtube + '" target="_blank"><i class="bi bi-youtube me-2"></i>YouTube</a>');
                    if (response.thread) socials.push('<a href="' + response.thread + '" target="_blank"><i class="bi bi-threads me-2"></i>Threads</a>');
                    previewHtml += socials.length ? socials.join(' &nbsp;|&nbsp; ') : '—';
                    previewHtml += '</p></div>';
                    previewHtml += '<div class="col-12 mt-2"><span class="badge ' + (response.is_active ? 'bg-success' : 'bg-secondary') + ' fze">' + (response.is_active ? '✓ Dynamic data active' : '✗ Using static defaults') + '</span></div>';
                    previewHtml += '</div>';
                    $('#admin-info-preview-body').html(previewHtml);
                } else {
                    $('#admin-info-toggle').prop('checked', false);
                    $('#admin-info-preview-body').html('<p class="text-muted fze text-center mb-0"><i class="bi bi-info-circle me-2"></i>No admin info saved yet. Fill the form and save.</p>');
                }
            }).fail(function() {
                $('#admin-info-preview-body').html('<p class="text-danger fze text-center mb-0"><i class="bi bi-exclamation-triangle me-2"></i>Failed to load admin info.</p>');
            });
        }

        // Load when nav is clicked
        $(document).on('click', '.nav-admin-info', function() {
            loadAdminInfo();
        });

        // Save admin info form
        $('#admin-info-form').on('submit', function(e) {
            e.preventDefault();
            let formData = new FormData(this);
            $.ajax({
                url: '{{ route("save-admin-info") }}',
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.status == 'success') {
                        $('#admin-info-form').find('.admin-info-form-result').html('<div class="alert alert-success alert-dismissible fade show text-center fze" role="alert"><strong><i class="bi bi-emoji-smile me-3"></i>' + response.message + '</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                        loadAdminInfo();
                    }
                },
                error: function(xhr) {
                    let errors = (xhr.responseJSON && xhr.responseJSON.errors) ? Object.values(xhr.responseJSON.errors).flat().join('<br>') : (xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'An error occurred.');
                    $('#admin-info-form').find('.admin-info-form-result').html('<div class="alert alert-info alert-dismissible fade show text-center fze" role="alert"><strong><i class="bi bi-emoji-frown me-3"></i>' + errors + '</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                }
            });
        });

        // Toggle admin info active/inactive
        $(document).on('change', '#admin-info-toggle', function() {
            const isChecked = $(this).is(':checked');
            $.ajax({
                url: '{{ route("toggle-admin-info") }}',
                type: 'POST',
                data: { _token: '{{ csrf_token() }}', is_active: isChecked ? 1 : 0 },
                success: function(response) {
                    if (response.status == 'success') {
                        $('#admin-info-form').find('.admin-info-form-result').html('<div class="alert alert-success alert-dismissible fade show text-center fze" role="alert"><strong><i class="bi bi-emoji-smile me-3"></i>' + response.message + '</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                        loadAdminInfo();
                    }
                },
                error: function() {
                    $('#admin-info-toggle').prop('checked', !isChecked);
                    alert('Failed to toggle admin info status.');
                }
            });
        });

        // ─── BANK DETAILS CRUD ──────────────────────────────────────────

        // Load bank details data into form and preview
        function loadBankDetails() {
            $.get('{{ route("fetch-bank-details") }}', (response) => {
                if (response && response.id) {
                    $('#bank-account-number').val(response.account_number || '');
                    $('#bank-ifsc-code').val(response.ifsc_code || '');
                    $('#bank-holder-name').val(response.holder_name || '');
                    $('#bank-name').val(response.bank_name || '');
                    $('#bank-branch-name').val(response.branch_name || '');
                    // Show QR preview
                    if (response.qr_image) {
                        $('#bank-qr-preview').html('<img src="' + '{{ asset("storage") }}/' + response.qr_image + '" alt="QR Code" style="max-height:150px;border:1px solid #ddd;padding:5px;border-radius:8px;">');
                    } else {
                        $('#bank-qr-preview').html('<p class="text-muted fze mb-0"><i class="bi bi-image me-2"></i>No QR code uploaded yet.</p>');
                    }
                    // Show preview card
                    let previewHtml = '<div class="row">';
                    previewHtml += '<div class="col-md-4"><strong class="fze">Account Number:</strong><p class="fze text-muted mb-2">' + (response.account_number || '—') + '</p></div>';
                    previewHtml += '<div class="col-md-4"><strong class="fze">IFSC Code:</strong><p class="fze text-muted mb-2">' + (response.ifsc_code || '—') + '</p></div>';
                    previewHtml += '<div class="col-md-4"><strong class="fze">Holder Name:</strong><p class="fze text-muted mb-2">' + (response.holder_name || '—') + '</p></div>';
                    previewHtml += '<div class="col-md-4"><strong class="fze">Bank Name:</strong><p class="fze text-muted mb-2">' + (response.bank_name || '—') + '</p></div>';
                    previewHtml += '<div class="col-md-4"><strong class="fze">Branch Name:</strong><p class="fze text-muted mb-2">' + (response.branch_name || '—') + '</p></div>';
                    if (response.qr_image) {
                        previewHtml += '<div class="col-md-4"><strong class="fze">QR Code:</strong><br><img src="' + '{{ asset("storage") }}/' + response.qr_image + '" alt="QR Code" style="max-height:100px;border:1px solid #ddd;padding:5px;border-radius:8px;"></div>';
                    }
                    previewHtml += '</div>';
                    $('#bank-details-preview-body').html(previewHtml);
                } else {
                    $('#bank-qr-preview').html('');
                    $('#bank-details-preview-body').html('<p class="text-muted fze text-center mb-0"><i class="bi bi-info-circle me-2"></i>No bank details saved yet. Fill the form and save.</p>');
                }
            }).fail(function() {
                $('#bank-details-preview-body').html('<p class="text-danger fze text-center mb-0"><i class="bi bi-exclamation-triangle me-2"></i>Failed to load bank details.</p>');
            });
        }

        // Load when nav is clicked
        $(document).on('click', '.nav-bank-details-content', function() {
            loadBankDetails();
        });

        // Save bank details form
        $('#bank-details-form').on('submit', function(e) {
            e.preventDefault();
            let formData = new FormData(this);
            let $form = $(this);
            let btn = $form.find('button[type="submit"]');
            btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span>');
            $.ajax({
                url: '{{ route("save-bank-details") }}',
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.status == 'success') {
                        $form.find('.bank-details-form-result').html('<div class="alert alert-success alert-dismissible fade show text-center fze" role="alert"><strong><i class="bi bi-emoji-smile me-3"></i>' + response.message + '</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                        loadBankDetails();
                    }
                },
                error: function(xhr) {
                    let errors = (xhr.responseJSON && xhr.responseJSON.errors) ? Object.values(xhr.responseJSON.errors).flat().join('<br>') : (xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'An error occurred.');
                    $form.find('.bank-details-form-result').html('<div class="alert alert-danger alert-dismissible fade show text-center fze" role="alert"><strong><i class="bi bi-emoji-frown me-3"></i>' + errors + '</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                },
                complete: function() {
                    btn.prop('disabled', false).html('<i class="bi bi-save me-2"></i>Save Bank Details');
                }
            });
        });

        // ─── University Courses ───
        let uniCurrentPage = 1;

        $(document).on('click', '.nav-academics-university-courses', function() {
            uniCurrentPage = 1;
            loadUniversityCourses();
        });

        function loadUniversityCourses(page) {
            page = page || 1;
            uniCurrentPage = page;
            let code = $('#uni-course-code-filter').val();
            let dept = $('#uni-course-dept-filter').val();
            let data = { page: page, per_page: 15 };
            if (code) data.code = code;
            if (dept) data.department = dept;

            $.get('{{ route("fetch-university-courses") }}', data, function(response) {
                let html = '';
                if (!response.data || response.data.length === 0) {
                    html = '<tr><td colspan="12" class="text-center text-muted fze">No courses found.</td></tr>';
                    $('#uni-courses-body').html(html);
                    $('#uni-courses-pagination').html('');
                    return;
                }
                let srNo = response.from;
                response.data.forEach(function(c) {
                    html += '<tr>';
                    html += '<td class="fze">' + srNo + '</td>';
                    srNo++;
                    html += '<td class="fze">' + (c.code || '') + '</td>';
                    html += '<td class="fze text-capitalize">' + (c.course || '') + '</td>';
                    html += '<td class="fze">' + (c.duration || '') + '</td>';
                    html += '<td class="fze">' + (c.eligibility || '') + '</td>';
                    html += '<td class="fze">' + (c.certification_body || '') + '</td>';
                    html += '<td class="fze">' + (c.student_fees ? '₹' + Number(c.student_fees).toLocaleString('en-IN') : '-') + '</td>';
                    html += '<td class="fze">' + (c.center_new_student_fees ? '₹' + Number(c.center_new_student_fees).toLocaleString('en-IN') : '-') + '</td>';
                    html += '<td class="fze">' + (c.center_old_student_fees ? '₹' + Number(c.center_old_student_fees).toLocaleString('en-IN') : '-') + '</td>';
                    html += '<td class="fze">' + (c.admission_fees ? '₹' + Number(c.admission_fees).toLocaleString('en-IN') : '-') + '</td>';
                    html += '<td class="fze">' + (c.department || '<span class="text-muted">Unassigned</span>') + '</td>';
                    html += '<td><button class="btn btn-sm btn-outline-primary fze edit-uni-course" data-id="' + c.id + '" data-code="' + (c.code || '') + '" data-course="' + (c.course || '').replace(/"/g, '&quot;') + '" data-duration="' + (c.duration || '').replace(/"/g, '&quot;') + '" data-cert-body="' + (c.certification_body || '').replace(/"/g, '&quot;') + '" data-student-fees="' + (c.student_fees || '') + '" data-new-fees="' + (c.center_new_student_fees || '') + '" data-old-fees="' + (c.center_old_student_fees || '') + '" data-admission-fees="' + (c.admission_fees || '') + '" data-department="' + (c.department || '') + '" data-eligibility="' + (c.eligibility || '').replace(/"/g, '&quot;') + '"><i class="bi bi-pencil-square me-1"></i>Edit</button></td>';
                    html += '</tr>';
                });
                $('#uni-courses-body').html(html);

                // Pagination
                let pagHtml = '';
                let lastPage = response.last_page;
                if (lastPage > 1) {
                    pagHtml += '<nav><ul class="pagination pagination-sm mb-0 fze">';
                    pagHtml += '<li class="page-item' + (response.current_page <= 1 ? ' disabled' : '') + '"><a class="page-link uni-course-page" href="#" data-page="' + (response.current_page - 1) + '">&laquo;</a></li>';
                    for (let p = 1; p <= lastPage; p++) {
                        pagHtml += '<li class="page-item' + (p === response.current_page ? ' active' : '') + '"><a class="page-link uni-course-page" href="#" data-page="' + p + '">' + p + '</a></li>';
                    }
                    pagHtml += '<li class="page-item' + (response.current_page >= lastPage ? ' disabled' : '') + '"><a class="page-link uni-course-page" href="#" data-page="' + (response.current_page + 1) + '">&raquo;</a></li>';
                    pagHtml += '</ul></nav>';
                    pagHtml += '<small class="text-muted fze">Showing ' + response.from + ' to ' + response.to + ' of ' + response.total + ' courses</small>';
                }
                $('#uni-courses-pagination').html(pagHtml);
            });
        }

        $(document).on('click', '.uni-course-page', function(e) {
            e.preventDefault();
            if (!$(this).parent().hasClass('disabled')) {
                loadUniversityCourses($(this).data('page'));
            }
        });

        $(document).on('click', '.edit-uni-course', function() {
            let btn = $(this);
            $('#uce-id').val(btn.data('id'));
            $('#uce-code').val(btn.data('code'));
            $('#uce-course').val(btn.data('course'));
            $('#uce-duration').val(btn.data('duration'));
            $('#uce-cert-body').val(btn.data('cert-body'));
            $('#uce-student-fees').val(btn.data('student-fees'));
            $('#uce-new-fees').val(btn.data('new-fees'));
            $('#uce-old-fees').val(btn.data('old-fees'));
            $('#uce-admission-fees').val(btn.data('admission-fees'));
            $('#uce-department').val(btn.data('department'));
            $('#uce-eligibility').val(btn.data('eligibility'));
            $('#uniCourseEditModal').modal('show');
        });

        function saveUniversityCourse() {
            let formData = new FormData($('#uni-course-edit-form')[0]);
            let btn = $('#uni-course-edit-form').closest('.modal').find('.btn-success');
            btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> Saving...');
            $.ajax({
                url: '{{ route("save-university-course") }}',
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.status === 200) {
                        $('#uni-course-edit-result').html('<div class="alert alert-success alert-dismissible fade show text-center fze" role="alert"><strong>' + response.message + '</strong><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>');
                        loadUniversityCourses();
                        setTimeout(function() { $('#uniCourseEditModal').modal('hide'); }, 1500);
                    }
                },
                error: function(xhr) {
                    let errors = (xhr.responseJSON && xhr.responseJSON.errors) ? Object.values(xhr.responseJSON.errors).flat().join('<br>') : (xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'An error occurred.');
                    $('#uni-course-edit-result').html('<div class="alert alert-danger alert-dismissible fade show text-center fze" role="alert"><strong>' + errors + '</strong><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>');
                },
                complete: function() {
                    btn.prop('disabled', false).html('<i class="bi bi-save me-1"></i> Save Changes');
                }
            });
        }

        $(document).on('submit', '.aha-edge-delete', function(e) {
            e.preventDefault();
            let form = $(this);
            let url = form.attr('action');
            $.ajax({
                url: url, type: "DELETE", data: form.serialize(),
                success: function(response) {
                    $('.show-aha-edge-content-view-data').html('<div class="alert alert-danger fze text-center alert-dismissible fade show" role="alert"><strong>' + response.message + '</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                    fetchAhaEdgeContent();
                },
                error: function(response) { $('.show-aha-edge-content-view-data').html('<div class="alert alert-danger fze text-center alert-dismissible fade show" role="alert"><strong>Error deleting.</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>'); }
            });
        });

        $(document).on('click', '.update-aha-edge-tr', function() {
            const id = $(this).data('id');
            $('#update-aha-edge-modal').data('id', id);
            $.get('{{ route("fetch-aha-edge-content") }}', function(response) {
                const item = response.find(function(c) { return c.id == id; });
                if (item) {
                    // Store the full record so the modal can prefill every
                    // field (including the Quill content) when it is shown.
                    $('#update-aha-edge-modal').data('item', item);
                    prefillAhaEdgeModal();
                }
            });
        });

        $('#update-aha-edge-modal-form').on('submit', function(e) {
            e.preventDefault();
            $('#update-aha-edge-content').val(updateAhaEdgeQuill.root.innerHTML);
            let formData = new FormData(this);
            const itemId = $('#update-aha-edge-modal').data('id');
            $.ajax({
                url: "{{ route('update-aha-edge-content', ['id' => '__ID__']) }}".replace('__ID__', itemId),
                method: 'POST', data: formData, processData: false, contentType: false,
                success: function(response) {
                    if (response.status == 'success') {
                        $('#update-aha-edge-modal').find('.update-aha-edge-modal-result').html('<div class="alert alert-success alert-dismissible fade show text-center fze" role="alert"><strong><i class="bi bi-emoji-smile me-3"></i>' + response.message + '</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                        fetchAhaEdgeContent();
                        $('#update-aha-edge-modal-form')[0].reset();
                        setTimeout(function() { $('#update-aha-edge-modal .btn-close').click(); }, 2000);
                    }
                },
                error: function(xhr) {
                    let errors = (xhr.responseJSON && xhr.responseJSON.errors) ? Object.values(xhr.responseJSON.errors).flat().join('<br>') : (xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'An error occurred.');
                    $('#update-aha-edge-modal').find('.update-aha-edge-modal-result').html('<div class="alert alert-info alert-dismissible fade show text-center fze" role="alert"><strong><i class="bi bi-emoji-frown me-3"></i>' + errors + '</strong><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                    setTimeout(function() { $('#update-aha-edge-modal .btn-close').click(); }, 2000);
                }
            });
        });

        // ═══════════════ RENEWAL CERTIFICATES ═══════════════

        // Load year filter and certificates on nav click
        $(document).on('click', '.nav-admin-renewal-certificates', function() {
            loadRenewalCertYearFilter();
        });

        window.loadRenewalCertYearFilter = function() {
            $.get('{{ route("admin-renewal-certificates") }}', function(res) {
                if (res.status === 200 && res.available_years) {
                    var select = $('#renewal-cert-year-filter');
                    select.html('<option value="">-- All Years --</option>');
                    res.available_years.forEach(function(year) {
                        select.append('<option value="' + year + '">' + year + '</option>');
                    });
                    // Auto-load data when opening
                    loadRenewalCertificates();
                }
            });
        };

        window.loadRenewalCertificates = function() {
            var year = $('#renewal-cert-year-filter').val();
            var container = $('#renewal-certificates-container');
            container.html('<p class="text-center fze py-4"><i class="bi bi-hourglass-split me-2"></i>Loading...</p>');

            $.get('{{ route("admin-renewal-certificates") }}', { year: year }, function(res) {
                if (res.status === 200) {
                    if (res.requests.length === 0) {
                        container.html('<p class="text-muted fze text-center py-4"><i class="bi bi-info-circle me-2"></i>No approved renewals found' + (year ? ' for year ' + year : '') + '.</p>');
                        return;
                    }
                    var html = '<table class="table table-bordered table-striped table-hover mb-0">' +
                        '<thead style="background-color:#ffcbc8;">' +
                            '<tr>' +
                                '<th class="text-capitalize fze text-center" style="color:#7a0202;">#</th>' +
                                '<th class="text-capitalize fze" style="color:#7a0202;">Institute Name</th>' +
                                '<th class="text-capitalize fze text-center" style="color:#7a0202;">Centre Code</th>' +
                                '<th class="text-capitalize fze text-center" style="color:#7a0202;">Renewal Year</th>' +
                                '<th class="text-capitalize fze text-center" style="color:#7a0202;">Duration</th>' +
                                '<th class="text-capitalize fze text-center" style="color:#7a0202;">Approved On</th>' +
                                '<th class="text-capitalize fze text-center" style="color:#7a0202;">New Expiry</th>' +
                                '<th class="text-capitalize fze text-center" style="color:#7a0202;">Actions</th>' +
                            '</tr>' +
                        '</thead><tbody>';
                    res.requests.forEach(function(req, i) {
                        var durationText = req.duration_years ? parseInt(req.duration_years) + ' yr' : '—';
                        var sourceBadge = req.source === 'legacy' ? ' <span class="badge bg-secondary fze" title="Legacy renewal data">Legacy</span>' : '';
                        html += '<tr>' +
                            '<td class="fze text-center">' + (i + 1) + '</td>' +
                            '<td class="fze text-capitalize"><strong>' + req.institute_name + '</strong>' + sourceBadge + '</td>' +
                            '<td class="fze text-center">' + req.institute_code + '</td>' +
                            '<td class="fze text-center"><span class="badge" style="background-color:#7a0202;">' + req.renewal_year + '</span></td>' +
                            '<td class="fze text-center">' + durationText + '</td>' +
                            '<td class="fze text-center">' + req.actioned_at + '</td>' +
                            '<td class="fze text-center">' + req.new_expiry_date + '</td>' +
                            '<td class="fze text-center">' +
                                '<button class="btn btn-sm me-1 fze" style="background-color:#7a0202;color:white;" onclick="window.open(\'{{ url("admin/renewal/certificate") }}/' + req.id + '\', \'_blank\')"><i class="bi bi-file-earmark-pdf me-1"></i>Certificate</button>' +
                            '</td>' +
                            '</tr>';
                    });
                    html += '</tbody></table>';
                    container.html(html);
                } else {
                    container.html('<p class="text-danger fze text-center py-4"><i class="bi bi-exclamation-triangle me-2"></i>Failed to load data.</p>');
                }
            }).fail(function() {
                container.html('<p class="text-danger fze text-center py-4"><i class="bi bi-exclamation-triangle me-2"></i>Failed to load data.</p>');
            });
        };

        // ── Old Department / Course / Subject Views ──
        function loadOldDepartments(page) {
            page = page || 1;
            var search = $('#old-dept-search').val() || '';
            var visibilityFilter = $('#old-dept-status-filter').val() || '';
            var tbody = $('#old-departments-tbody');
            var empty = $('#old-departments-empty');
            tbody.html('<tr><td colspan="5" class="text-center fze py-3"><div class="spinner-border spinner-border-sm text-primary me-2"></div>Loading...</td></tr>');
            empty.hide();
            $.ajax({
                url: '{{ route("admin-old-departments") }}',
                type: 'GET',
                data: { page: page, per_page: 20, search: search, status: visibilityFilter },
                success: function(res) {
                    tbody.empty();
                    if (res.data && res.data.length > 0) {
                        $.each(res.data, function(i, item) {
                            var statusBadge = item.is_visible == 1
                                ? '<span class="badge bg-success"><i class="bi bi-eye me-1"></i>Visible</span>'
                                : '<span class="badge bg-secondary"><i class="bi bi-eye-slash me-1"></i>Hidden</span>';
                            var description = (item.department_content || '').substring(0, 60);
                            if ((item.department_content || '').length > 60) description += '...';
                            tbody.append(
                                '<tr>' +
                                '<td class="fze main-font text-center">' + (i + 1) + '</td>' +
                                '<td class="fze main-font text-capitalize">' + (item.department || 'N/A') + '</td>' +
                                '<td class="fze main-font">' + description + '</td>' +
                                '<td class="fze main-font text-center">' + statusBadge + '</td>' +
                                '<td class="fze main-font text-center">' +
                                    '<button class="btn btn-info shadow-none border-0 me-1 edit-old-dept-btn" data-bs-toggle="modal" data-bs-target="#edit-old-department-modal" data-id="' + item.id + '" data-name="' + (item.department || '') + '" data-content="' + (item.department_content || '') + '" data-visible="' + (item.is_visible == 1 ? 1 : 0) + '"><i class="fa-solid fa-pen-to-square"></i></button>' +
                                    '<button class="btn btn-danger shadow-none border-0 delete-old-dept-btn" data-id="' + item.id + '"><i class="fa-solid fa-trash"></i></button>' +
                                '</td>' +
                                '</tr>'
                            );
                        });
                        var pagination = '<nav><ul class="pagination pagination-sm">';
                        if (res.prev_page_url) {
                            pagination += '<li class="page-item"><a class="page-link fze" href="javascript:void(0)" onclick="loadOldDepartments(' + (res.current_page - 1) + ')">Previous</a></li>';
                        }
                        for (var p = 1; p <= res.last_page; p++) {
                            pagination += '<li class="page-item ' + (p === res.current_page ? 'active' : '') + '"><a class="page-link fze" href="javascript:void(0)" onclick="loadOldDepartments(' + p + ')">' + p + '</a></li>';
                        }
                        if (res.next_page_url) {
                            pagination += '<li class="page-item"><a class="page-link fze" href="javascript:void(0)" onclick="loadOldDepartments(' + (res.current_page + 1) + ')">Next</a></li>';
                        }
                        pagination += '</ul></nav>';
                        $('#old-departments-pagination').html(pagination);
                    } else {
                        tbody.html('');
                        empty.show();
                        $('#old-departments-pagination').empty();
                    }
                },
                error: function() {
                    tbody.html('<tr><td colspan="5" class="text-center fze text-danger py-4"><i class="bi bi-exclamation-triangle me-2"></i>Failed to load data.</td></tr>');
                }
            });
        }

        $(document).on('click', '.nav-old-departments', function() { loadOldDepartments(1); });
        $(document).on('click', '.nav-academics-old-add-department', function() { loadOldDepartments(1); });
        $(document).on('change', '#old-dept-status-filter', function() { loadOldDepartments(1); });
        var oldDeptSearchTimer;
        $(document).on('keyup', '#old-dept-search', function() {
            clearTimeout(oldDeptSearchTimer);
            oldDeptSearchTimer = setTimeout(function() { loadOldDepartments(1); }, 500);
        });

        // ── Old Department Edit ──
        $(document).on('click', '.edit-old-dept-btn', function() {
            var btn = $(this);
            $('#edit-old-dept-id').val(btn.data('id'));
            $('#edit-old-dept-name').val(btn.data('name'));
            $('#edit-old-dept-content').val(btn.data('content'));
            $('#edit-old-dept-visible').prop('checked', btn.data('visible') == 1);
            $('.edit-old-department-result').empty();
        });

        $(document).on('submit', '#edit-old-department-form', function(e) {
            e.preventDefault();
            var $form = $(this);
            var btn = $form.find('button[type="submit"]');
            btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span>');
            $.ajax({
                url: '{{ route("academics-old-update-department") }}',
                method: 'POST',
                data: $form.serialize(),
                success: function(r) {
                    if (r.status === 'success') {
                        $('#edit-old-department-modal').modal('hide');
                        loadOldDepartments(1);
                    } else {
                        $form.find('.edit-old-department-result').html('<div class="alert alert-danger fze alert-dismissible fade show"><strong>' + (r.message || 'Something went wrong.') + '</strong><button type="button" class="btn-close shadow-none" data-bs-dismiss="alert"></button></div>');
                    }
                },
                error: function(xhr) {
                    var msg = 'Something went wrong.';
                    if (xhr.responseJSON && xhr.responseJSON.message) msg = xhr.responseJSON.message;
                    $form.find('.edit-old-department-result').html('<div class="alert alert-danger fze alert-dismissible fade show"><strong>' + msg + '</strong><button type="button" class="btn-close shadow-none" data-bs-dismiss="alert"></button></div>');
                },
                complete: function() { btn.prop('disabled', false).html('Save Changes'); }
            });
        });

        // ── Old Department Delete ──
        $(document).on('click', '.delete-old-dept-btn', function() {
            if (!confirm('Delete this department?')) return;
            var id = $(this).data('id');
            var btn = $(this);
            btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span>');
            $.ajax({
                url: '{{ route("academics-old-delete-department") }}',
                method: 'POST',
                data: { id: id, _token: '{{ csrf_token() }}' },
                success: function(r) {
                    if (r.status === 'success') {
                        loadOldDepartments(1);
                    } else {
                        alert(r.message || 'Failed to delete.');
                    }
                },
                error: function() { alert('Failed to delete department.'); },
                complete: function() { btn.prop('disabled', false).html('<i class="fa-solid fa-trash"></i>'); }
            });
        });

        // ── Old Department Add Form (updated for new fields) ──
        $(document).on('submit', '#academics-old-add-department-form', function(e) {
            e.preventDefault();
            var $form = $(this);
            var btn = $form.find('button[type="submit"]');
            btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span>');
            $.ajax({
                url: '{{ route("academics-old-add-department") }}',
                method: 'POST',
                data: $form.serialize(),
                success: function(r) {
                    $form.find('.academics-old-add-department-result-inner').html('<div class="alert alert-success fze alert-dismissible fade show"><strong>' + r.message + '</strong><button type="button" class="btn-close shadow-none" data-bs-dismiss="alert"></button></div>');
                    $form[0].reset();
                    $form.find('#academics-old-department-visibility').prop('checked', true);
                    if (typeof loadOldDepartments === 'function') loadOldDepartments(1);
                    if (typeof refreshOldDepartmentDropdowns === 'function') refreshOldDepartmentDropdowns();
                    setTimeout(function(){ $form.find('.alert').alert('close'); }, 3000);
                },
                error: function(xhr) {
                    var msg = 'Something went wrong.';
                    if (xhr.responseJSON && xhr.responseJSON.message) msg = xhr.responseJSON.message;
                    $form.find('.academics-old-add-department-result-inner').html('<div class="alert alert-danger fze alert-dismissible fade show"><strong>' + msg + '</strong><button type="button" class="btn-close shadow-none" data-bs-dismiss="alert"></button></div>');
                },
                complete: function() { btn.prop('disabled', false).html('Submit'); }
            });
        });

        function loadOldCourses(page) {
            page = page || 1;
            var search = $('#old-course-search').val() || '';
            var dept = $('#old-course-dept-filter').val() || '';
            var tbody = $('#old-courses-tbody');
            var empty = $('#old-courses-empty');
            tbody.html('<tr><td colspan="7" class="text-center fze py-3"><div class="spinner-border spinner-border-sm text-primary me-2"></div>Loading...</td></tr>');
            empty.hide();
            $.ajax({
                url: '{{ route("admin-old-courses") }}',
                type: 'GET',
                data: { page: page, per_page: 20, search: search, department: dept },
                success: function(res) {
                    tbody.empty();
                    if (res.data && res.data.length > 0) {
                        $.each(res.data, function(i, item) {
                            tbody.append(
                                '<tr>' +
                                '<td class="fze main-font text-center">' + item.id + '</td>' +
                                '<td class="fze main-font">' + (item.short_name || 'N/A') + '</td>' +
                                '<td class="fze main-font">' + (item.course || 'N/A') + '</td>' +
                                '<td class="fze main-font text-capitalize">' + (item.department || 'N/A') + '</td>' +
                                '<td class="fze main-font text-center">' + (item.duration || 'N/A') + '</td>' +
                                '<td class="fze main-font text-center">' + (item.eligibility || 'N/A') + '</td>' +
                                '<td class="fze main-font text-center">' + (item.student_fees ? 'Rs. ' + item.student_fees : 'N/A') + '</td>' +
                                '</tr>'
                            );
                        });
                        var pagination = '<nav><ul class="pagination pagination-sm">';
                        if (res.prev_page_url) {
                            pagination += '<li class="page-item"><a class="page-link fze" href="javascript:void(0)" onclick="loadOldCourses(' + (res.current_page - 1) + ')">Previous</a></li>';
                        }
                        for (var p = 1; p <= res.last_page; p++) {
                            pagination += '<li class="page-item ' + (p === res.current_page ? 'active' : '') + '"><a class="page-link fze" href="javascript:void(0)" onclick="loadOldCourses(' + p + ')">' + p + '</a></li>';
                        }
                        if (res.next_page_url) {
                            pagination += '<li class="page-item"><a class="page-link fze" href="javascript:void(0)" onclick="loadOldCourses(' + (res.current_page + 1) + ')">Next</a></li>';
                        }
                        pagination += '</ul></nav>';
                        $('#old-courses-pagination').html(pagination);
                    } else {
                        tbody.html('');
                        empty.show();
                        $('#old-courses-pagination').empty();
                    }
                },
                error: function() {
                    tbody.html('<tr><td colspan="8" class="text-center fze text-danger py-4"><i class="bi bi-exclamation-triangle me-2"></i>Failed to load data.</td></tr>');
                }
            });
        }

        function loadOldCourseFilters() {
            // Populate department filter from clg_department_old
            $.get('{{ route("academics-old-fetch-departments") }}', function(res) {
                if (res && res.length > 0) {
                    var html = '<option value="">-- All Departments --</option>';
                    $.each(res, function(i, item) {
                        if (item.department) {
                            html += '<option value="' + item.department + '">' + item.department + '</option>';
                        }
                    });
                    $('#old-course-dept-filter').html(html);
                    // Also populate the add course form department dropdown
                    var formHtml = '<option value="">-- Select Department --</option>';
                    $.each(res, function(i, item) {
                        if (item.department) {
                            formHtml += '<option value="' + item.department + '">' + item.department + '</option>';
                        }
                    });
                    $('#academics-old-course-department').html(formHtml);
                }
            });
        }

        $(document).on('click', '.nav-old-courses', function() { loadOldCourses(1); });
        $(document).on('click', '.nav-academics-old-add-course', function() {
            loadOldCourseFilters();
            loadOldCourses(1);
        });

        $(document).on('change', '#old-course-dept-filter', function() { loadOldCourses(1); });
        var oldCourseSearchTimer;
        $(document).on('keyup', '#old-course-search', function() {
            clearTimeout(oldCourseSearchTimer);
            oldCourseSearchTimer = setTimeout(function() { loadOldCourses(1); }, 500);
        });

        function loadOldSubjects(page) {
            page = page || 1;
            var search = $('#old-subject-search').val() || '';
            var dept = $('#old-subject-dept-filter').val() || '';
            var course = $('#old-subject-course-filter').val() || '';
            var term = $('#old-subject-term-filter').val() || '';
            var tbody = $('#old-subjects-tbody');
            var empty = $('#old-subjects-empty');
            tbody.html('<tr><td colspan="7" class="text-center fze py-3"><div class="spinner-border spinner-border-sm text-primary me-2"></div>Loading...</td></tr>');
            empty.hide();
            $.ajax({
                url: '{{ route("admin-old-subjects") }}',
                type: 'GET',
                data: { page: page, per_page: 20, search: search, department: dept, course: course, term: term },
                success: function(res) {
                    tbody.empty();
                    if (res.data && res.data.length > 0) {
                        $.each(res.data, function(i, item) {
                            tbody.append(
                                '<tr>' +
                                '<td class="fze main-font text-center">' + item.id + '</td>' +
                                '<td class="fze main-font">' + (item.subject || 'N/A') + '</td>' +
                                '<td class="fze main-font text-center">' + (item.subject_code || 'N/A') + '</td>' +
                                '<td class="fze main-font text-capitalize">' + (item.department || 'N/A') + '</td>' +
                                '<td class="fze main-font">' + (item.courseName || 'N/A') + '</td>' +
                                '<td class="fze main-font text-center">' + (item.duration || 'N/A') + '</td>' +
                                '<td class="fze main-font text-center">' + (item.term || 'N/A') + '</td>' +
                                '</tr>'
                            );
                        });
                        var pagination = '<nav><ul class="pagination pagination-sm">';
                        if (res.prev_page_url) {
                            pagination += '<li class="page-item"><a class="page-link fze" href="javascript:void(0)" onclick="loadOldSubjects(' + (res.current_page - 1) + ')">Previous</a></li>';
                        }
                        for (var p = 1; p <= res.last_page; p++) {
                            pagination += '<li class="page-item ' + (p === res.current_page ? 'active' : '') + '"><a class="page-link fze" href="javascript:void(0)" onclick="loadOldSubjects(' + p + ')">' + p + '</a></li>';
                        }
                        if (res.next_page_url) {
                            pagination += '<li class="page-item"><a class="page-link fze" href="javascript:void(0)" onclick="loadOldSubjects(' + (res.current_page + 1) + ')">Next</a></li>';
                        }
                        pagination += '</ul></nav>';
                        $('#old-subjects-pagination').html(pagination);
                    } else {
                        tbody.html('');
                        empty.show();
                        $('#old-subjects-pagination').empty();
                    }
                },
                error: function() {
                    tbody.html('<tr><td colspan="7" class="text-center fze text-danger py-4"><i class="bi bi-exclamation-triangle me-2"></i>Failed to load data.</td></tr>');
                }
            });
        }

        // Populate the dependent course filter for the selected department
        function loadOldSubjectCourseFilter(dept) {
            var $course = $('#old-subject-course-filter');
            if (!dept) {
                $course.prop('disabled', true).html('<option value="">-- Select Department First --</option>');
                return;
            }
            $course.prop('disabled', true).html('<option value="">Loading courses...</option>');
            $.post('{{ route("academics-old-fetch-courses-by-dept") }}', { _token: '{{ csrf_token() }}', department: dept }, function(res) {
                var html = '<option value="">-- All Courses --</option>';
                if (res.courses && res.courses.length > 0) {
                    $.each(res.courses, function(i, c) {
                        var name = String(c.course || c.short_name || '').replace(/&/g, '&amp;').replace(/"/g, '&quot;').replace(/'/g, '&#39;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
                        html += '<option value="' + name + '">' + name + '</option>';
                    });
                } else {
                    html = '<option value="">-- No Courses Found --</option>';
                }
                $course.html(html).prop('disabled', false);
            }).fail(function() {
                $course.html('<option value="">-- Error Loading --</option>').prop('disabled', false);
            });
        }

        function loadOldSubjectFilters() {
            // Populate department filter from clg_department_old
            $.get('{{ route("admin-old-departments") }}', { per_page: 100 }, function(res) {
                if (res.data && res.data.length > 0) {
                    var html = '<option value="">-- All Departments --</option>';
                    $.each(res.data, function(i, item) {
                        if (item.department) {
                            html += '<option value="' + item.department + '">' + item.department + '</option>';
                        }
                    });
                    $('#old-subject-dept-filter').html(html);
                }
            });
            // Populate term filter from distinct terms in clg_subject_old
            $.get('{{ route("admin-old-subjects") }}', { per_page: 200 }, function(res) {
                var terms = {};
                if (res.data && res.data.length > 0) {
                    $.each(res.data, function(i, item) {
                        if (item.term) terms[item.term] = true;
                    });
                    var html = '<option value="">-- All Terms --</option>';
                    $.each(Object.keys(terms).sort(), function(i, t) {
                        html += '<option value="' + t + '">' + t + '</option>';
                    });
                    $('#old-subject-term-filter').html(html);
                }
            });
        }

        $(document).on('click', '.nav-old-subjects', function() {
            loadOldSubjectFilters();
            loadOldSubjectCourseFilter('');
            loadOldSubjects(1);
        });
        $(document).on('change', '#old-subject-dept-filter', function() {
            loadOldSubjectCourseFilter($(this).val());
            loadOldSubjects(1);
        });
        $(document).on('change', '#old-subject-course-filter', function() { loadOldSubjects(1); });
        $(document).on('change', '#old-subject-term-filter', function() { loadOldSubjects(1); });
        var oldSubjectSearchTimer;
        $(document).on('keyup', '#old-subject-search', function() {
            clearTimeout(oldSubjectSearchTimer);
            oldSubjectSearchTimer = setTimeout(function() { loadOldSubjects(1); }, 500);
        });

        // ═══════════════════════════════════════════════════════════════
        // ACADEMICS OLD - DEPARTMENT, COURSE, BATCH, SESSION, OCCUPIED, EXAM HELD
        // ═══════════════════════════════════════════════════════════════

        // ── Academics Old: Add Department ──
        $(document).on('submit', '#academics-old-add-department-form', function(e) {
            e.preventDefault();
            var $form = $(this);
            var btn = $form.find('button[type="submit"]');
            btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span>');
            $.ajax({
                url: '{{ route("academics-old-add-department") }}',
                method: 'POST',
                data: $form.serialize(),
                success: function(r) {
                    $form.find('.academics-old-add-department-result').html('<div class="alert alert-success fze alert-dismissible fade show"><strong>' + r.message + '</strong><button type="button" class="btn-close shadow-none" data-bs-dismiss="alert"></button></div>');
                    $form[0].reset();
                    if (typeof loadOldDepartments === 'function') loadOldDepartments(1);
                    setTimeout(function(){ $form.find('.alert').alert('close'); }, 3000);
                },
                error: function(xhr) {
                    var msg = 'Something went wrong.';
                    if (xhr.responseJSON && xhr.responseJSON.message) msg = xhr.responseJSON.message;
                    $form.find('.academics-old-add-department-result').html('<div class="alert alert-danger fze alert-dismissible fade show"><strong>' + msg + '</strong><button type="button" class="btn-close shadow-none" data-bs-dismiss="alert"></button></div>');
                },
                complete: function() { btn.prop('disabled', false).html('Submit'); }
            });
        });

        // ── Academics 22-26: Add Course ──
        $(document).on('submit', '#academics-old-add-course-form', function(e) {
            e.preventDefault();
            var $form = $(this);
            var btn = $form.find('button[type="submit"]');
            btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span>');
            $.ajax({
                url: '{{ route("academics-old-add-course") }}',
                method: 'POST',
                data: $form.serialize(),
                success: function(r) {
                    $form.find('.academics-old-add-course-result').html('<div class="alert alert-success fze alert-dismissible fade show"><strong>' + r.message + '</strong><button type="button" class="btn-close shadow-none" data-bs-dismiss="alert"></button></div>');
                    $form[0].reset();
                    if (typeof loadOldCourses === 'function') loadOldCourses(1);
                    setTimeout(function(){ $form.find('.alert').alert('close'); }, 3000);
                },
                error: function(xhr) {
                    var msg = 'Something went wrong.';
                    if (xhr.responseJSON && xhr.responseJSON.message) msg = xhr.responseJSON.message;
                    $form.find('.academics-old-add-course-result').html('<div class="alert alert-danger fze alert-dismissible fade show"><strong>' + msg + '</strong><button type="button" class="btn-close shadow-none" data-bs-dismiss="alert"></button></div>');
                },
                complete: function() { btn.prop('disabled', false).html('Submit'); }
            });
        });

        // ── Academics Old: View Course (load on nav click) ──
        function loadAcademicsOldViewCourses(page) {
            page = page || 1;
            var search = $('#old-view-course-search').val() || '';
            var dept = $('#old-view-course-dept-filter').val() || '';
            var tbody = $('#academics-old-view-course-tbody');
            var empty = $('#academics-old-view-course-empty');
            tbody.html('<tr><td colspan="8" class="text-center fze py-3"><div class="spinner-border spinner-border-sm text-primary me-2"></div>Loading...</td></tr>');
            empty.hide();
            $.ajax({
                url: '{{ route("admin-old-courses") }}',
                type: 'GET',
                data: { page: page, per_page: 20, search: search, department: dept },
                success: function(res) {
                    tbody.empty();
                    if (res.data && res.data.length > 0) {
                        $.each(res.data, function(i, item) {
                            tbody.append(
                                '<tr>' +
                                '<td class="fze main-font text-center">' + item.id + '</td>' +
                                '<td class="fze main-font">' + (item.short_name || 'N/A') + '</td>' +
                                '<td class="fze main-font">' + (item.course || 'N/A') + '</td>' +
                                '<td class="fze main-font text-capitalize">' + (item.department || 'N/A') + '</td>' +
                                '<td class="fze main-font text-center">' + (item.duration || 'N/A') + '</td>' +
                                '<td class="fze main-font text-center">' + (item.eligibility || 'N/A') + '</td>' +
                                '<td class="fze main-font text-center">' + (item.student_fees ? 'Rs. ' + item.student_fees : '—') + '</td>' +
                                '<td class="fze main-font text-center">' +
                                    '<button class="btn btn-info shadow-none border-0 view-old-course-btn" data-bs-toggle="modal" data-bs-target="#view-old-course-modal"' +
                                        ' data-id="' + item.id + '"' +
                                        ' data-short="' + (item.short_name || '') + '"' +
                                        ' data-name="' + (item.course || '') + '"' +
                                        ' data-dept="' + (item.department || '') + '"' +
                                        ' data-duration="' + (item.duration || '') + '"' +
                                        ' data-eligibility="' + (item.eligibility || '') + '"' +
                                        ' data-sfees="' + (item.student_fees || '') + '"' +
                                        ' data-cnfees="' + (item.center_new_student_fees || '') + '"' +
                                        ' data-cofees="' + (item.center_old_student_fees || '') + '"' +
                                        ' data-consfees="' + (item.consultant_fees || '') + '">' +
                                    '<i class="bi bi-eye"></i></button>' +
                                '</td>' +
                                '</tr>'
                            );
                        });
                        var pagination = '<nav><ul class="pagination pagination-sm">';
                        if (res.prev_page_url) {
                            pagination += '<li class="page-item"><a class="page-link fze" href="javascript:void(0)" onclick="loadAcademicsOldViewCourses(' + (res.current_page - 1) + ')">Previous</a></li>';
                        }
                        for (var p = 1; p <= res.last_page; p++) {
                            pagination += '<li class="page-item ' + (p === res.current_page ? 'active' : '') + '"><a class="page-link fze" href="javascript:void(0)" onclick="loadAcademicsOldViewCourses(' + p + ')">' + p + '</a></li>';
                        }
                        if (res.next_page_url) {
                            pagination += '<li class="page-item"><a class="page-link fze" href="javascript:void(0)" onclick="loadAcademicsOldViewCourses(' + (res.current_page + 1) + ')">Next</a></li>';
                        }
                        pagination += '</ul></nav>';
                        $('#academics-old-view-course-pagination').html(pagination);
                    } else {
                        tbody.html('');
                        empty.show();
                        $('#academics-old-view-course-pagination').empty();
                    }
                },
                error: function() {
                    tbody.html('<tr><td colspan="9" class="text-center fze text-danger py-4"><i class="bi bi-exclamation-triangle me-2"></i>Failed to load data.</td></tr>');
                }
            });
        }

        function loadViewCourseFilters() {
            $.get('{{ route("academics-old-fetch-departments") }}', function(res) {
                if (res && res.length > 0) {
                    var filterHtml = '<option value="">-- All Departments --</option>';
                    $.each(res, function(i, item) {
                        if (item.department) {
                            filterHtml += '<option value="' + item.department + '">' + item.department + '</option>';
                        }
                    });
                    $('#old-view-course-dept-filter').html(filterHtml);
                }
            });
        }

        $(document).on('click', '.nav-academics-old-view-course', function() {
            refreshOldDepartmentDropdowns();
            loadViewCourseFilters();
            loadAcademicsOldViewCourses(1);
        });
        $(document).on('change', '#old-view-course-dept-filter', function() { loadAcademicsOldViewCourses(1); });
        // ── Old Course View (read-only modal) ──
        $(document).on('click', '.view-old-course-btn', function() {
            var btn = $(this);
            $('#view-course-id').text(btn.data('id'));
            $('#view-course-short').text(btn.data('short') || 'N/A');
            $('#view-course-name').text(btn.data('name') || 'N/A');
            $('#view-course-dept').text(btn.data('dept') || 'N/A');
            $('#view-course-duration').text(btn.data('duration') || 'N/A');
            $('#view-course-eligibility').text(btn.data('eligibility') || 'N/A');
            $('#view-course-sfees').text(btn.data('sfees') ? 'Rs. ' + btn.data('sfees') : 'N/A');
            $('#view-course-cnfees').text(btn.data('cnfees') ? 'Rs. ' + btn.data('cnfees') : 'N/A');
            $('#view-course-cofees').text(btn.data('cofees') ? 'Rs. ' + btn.data('cofees') : 'N/A');
            $('#view-course-consfees').text(btn.data('consfees') ? 'Rs. ' + btn.data('consfees') : 'N/A');
        });

        var oldViewCourseSearchTimer;
        $(document).on('keyup', '#old-view-course-search', function() {
            clearTimeout(oldViewCourseSearchTimer);
            oldViewCourseSearchTimer = setTimeout(function() { loadAcademicsOldViewCourses(1); }, 500);
        });



        // ── Academics Old: Session ──
        function loadAcademicsOldSessions() {
            var tbody = $('#academics-old-session-tbody');
            var empty = $('#academics-old-session-empty');
            tbody.html('<tr><td colspan="6" class="text-center fze py-3"><div class="spinner-border spinner-border-sm text-primary me-2"></div>Loading...</td></tr>');
            empty.hide();
            $.ajax({
                url: '{{ route("academics-old-fetch-sessions") }}',
                type: 'GET',
                success: function(res) {
                    tbody.empty();
                    if (res.data && res.data.length > 0) {
                        $.each(res.data, function(i, item) {
                            var statusBadge = item.status == 'active' ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Inactive</span>';
                            tbody.append(
                                '<tr>' +
                                '<td class="fze main-font text-center">' + (i + 1) + '</td>' +
                                '<td class="fze main-font">' + (item.session_name || 'N/A') + '</td>' +
                                '<td class="fze main-font text-center">' + (formatDateForDisplay(item.start_date) || 'N/A') + '</td>' +
                                '<td class="fze main-font text-center">' + (formatDateForDisplay(item.end_date) || 'N/A') + '</td>' +
                                '<td class="fze main-font text-center">' + statusBadge + '</td>' +
                                '<td class="fze main-font text-center">' +
                                    '<button class="btn btn-sm btn-outline-primary fze me-1 edit-old-session-btn" type="button"' +
                                        ' data-id="' + item.id + '"' +
                                        ' data-name="' + (item.session_name || '') + '"' +
                                        ' data-start="' + (item.start_date || '') + '"' +
                                        ' data-end="' + (item.end_date || '') + '"' +
                                        ' data-status="' + (item.status || '') + '">' +
                                    '<i class="bi bi-pencil-square me-1"></i>Edit</button>' +
                                    '<div class="form-check form-switch d-inline-block m-0">' +
                                        '<input class="form-check-input toggle-old-session-status" type="checkbox" role="switch" data-id="' + item.id + '" data-is-current="' + (item.is_current ? 'true' : 'false') + '" ' + (item.status === 'active' ? 'checked' : '') + '>' +
                                    '</div>' +
                                '</td>' +
                                '</tr>'
                            );
                        });
                    } else {
                        tbody.html('');
                        empty.show();
                    }
                },
                error: function() {
                    tbody.html('<tr><td colspan="7" class="text-center fze text-danger py-4"><i class="bi bi-exclamation-triangle me-2"></i>Failed to load data.</td></tr>');
                }
            });
        }

        $(document).on('click', '.nav-academics-old-session', function() { loadAcademicsOldSessions(); });

        // Add Session
        $(document).on('submit', '#academics-old-add-session-form', function(e) {
            e.preventDefault();
            var $form = $(this);
            var btn = $form.find('button[type="submit"]');
            var startDate = convertDateToIso($form.find('[name="start_date"]').val());
            var endDate = convertDateToIso($form.find('[name="end_date"]').val());
            var formData = $form.serializeArray().map(function(field) {
                if (field.name === 'start_date') field.value = startDate;
                if (field.name === 'end_date') field.value = endDate;
                return field;
            });
            btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span>');
            $.ajax({
                url: '{{ route("academics-old-add-session") }}',
                method: 'POST',
                data: $.param(formData),
                success: function(r) {
                    $form.find('.academics-old-add-session-result').html('<div class="alert alert-success fze alert-dismissible fade show"><strong>' + r.message + '</strong><button type="button" class="btn-close shadow-none" data-bs-dismiss="alert"></button></div>');
                    $form[0].reset();
                    loadAcademicsOldSessions();
                    setTimeout(function(){ $form.find('.alert').alert('close'); }, 3000);
                },
                error: function(xhr) {
                    var msg = 'Something went wrong.';
                    if (xhr.responseJSON && xhr.responseJSON.message) msg = xhr.responseJSON.message;
                    $form.find('.academics-old-add-session-result').html('<div class="alert alert-danger fze alert-dismissible fade show"><strong>' + msg + '</strong><button type="button" class="btn-close shadow-none" data-bs-dismiss="alert"></button></div>');
                },
                complete: function() { btn.prop('disabled', false).html('<i class="bi bi-plus-circle me-1"></i>Add Session'); }
            });
        });

        // Toggle Session Status (Bootstrap switch)
        $(document).on('change', '.toggle-old-session-status', function() {
            var toggle = $(this);
            var id = toggle.data('id');
            var isCurrentSession = toggle.data('is-current') === true || toggle.data('is-current') === 'true';

            if (!toggle.prop('checked') && isCurrentSession) {
                toggle.prop('checked', true);
                if (typeof showLiveToast === 'function') {
                    showLiveToast('danger', 'Action Required', 'Please set another session as current before deactivating this one.');
                } else {
                    alert('Please set another session as current before deactivating this one.');
                }
                return;
            }

            $.ajax({
                url: '{{ route("academics-old-toggle-session-status", ["id" => "__ID__"]) }}'.replace('__ID__', id),
                method: 'PATCH',
                data: { _token: '{{ csrf_token() }}' },
                success: function(r) {
                    loadAcademicsOldSessions();
                },
                error: function(xhr) {
                    toggle.prop('checked', !toggle.prop('checked'));
                    var msg = 'Unable to update session status.';
                    if (xhr.responseJSON && xhr.responseJSON.message) msg = xhr.responseJSON.message;
                    if (typeof showLiveToast === 'function') {
                        showLiveToast('danger', 'Error', msg);
                    } else {
                        alert(msg);
                    }
                }
            });
        });

        // Edit Session - open modal
        $(document).on('click', '.edit-old-session-btn', function() {
            var btn = $(this);
            $('#edit-session-old-id').val(btn.data('id'));
            $('#edit-session-old-name').val(btn.data('name'));
            $('#edit-session-old-start').val(formatDateForDisplay(btn.data('start')));
            $('#edit-session-old-end').val(formatDateForDisplay(btn.data('end')));
            $('#edit-session-old-status').val(btn.data('status'));
            $('.edit-session-old-result').empty();
            $('#edit-session-old-modal').modal('show');
        });

        // Edit Session - submit
        $(document).on('submit', '#edit-session-old-form', function(e) {
            e.preventDefault();
            var $form = $(this);
            var btn = $form.find('button[type="submit"]');
            var startDate = convertDateToIso($form.find('[name="start_date"]').val());
            var endDate = convertDateToIso($form.find('[name="end_date"]').val());
            var formData = $form.serializeArray().map(function(field) {
                if (field.name === 'start_date') field.value = startDate;
                if (field.name === 'end_date') field.value = endDate;
                return field;
            });
            btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span>');
            $.ajax({
                url: '{{ route("academics-old-update-session", ["id" => "__ID__"]) }}'.replace('__ID__', $('#edit-session-old-id').val()),
                method: 'POST',
                data: $.param(formData) + '&_method=PATCH',
                success: function(r) {
                    if (r.status === 'success') {
                        $('#edit-session-old-modal').modal('hide');
                        loadAcademicsOldSessions();
                    } else {
                        $form.find('.edit-session-old-result').html('<div class="alert alert-danger fze">' + (r.message || 'Something went wrong.') + '</div>');
                    }
                },
                error: function(xhr) {
                    var msg = 'Something went wrong.';
                    if (xhr.responseJSON && xhr.responseJSON.message) msg = xhr.responseJSON.message;
                    $form.find('.edit-session-old-result').html('<div class="alert alert-danger fze">' + msg + '</div>');
                },
                complete: function() { btn.prop('disabled', false).html('<i class="bi bi-save me-1"></i>Update'); }
            });
        });

        // (Set Current removed from the old academic session — old student money cut is
        // now based on the institute's allotted old fee tier, not on the session.)

        // ── Academics Old: Occupied ──
        function loadAcademicsOldOccupied() {
            var tbody = $('#academics-old-occ-tbody');
            var empty = $('#academics-old-occ-empty');
            tbody.html('<tr><td colspan="8" class="text-center fze py-3"><div class="spinner-border spinner-border-sm text-primary me-2"></div>Loading...</td></tr>');
            empty.hide();
            $.ajax({
                url: '{{ route("academics-old-fetch-occupied") }}',
                type: 'GET',
                success: function(res) {
                    tbody.empty();
                    if (res.data && res.data.length > 0) {
                        $.each(res.data, function(i, item) {
                            var available = (item.total_seats || 0) - (item.filled_seats || 0);
                            tbody.append(
                                '<tr>' +
                                '<td class="fze main-font text-center">' + item.id + '</td>' +
                                '<td class="fze main-font text-capitalize">' + (item.department || 'N/A') + '</td>' +
                                '<td class="fze main-font">' + (item.course || 'N/A') + '</td>' +
                                '<td class="fze main-font text-center">' + (item.session || 'N/A') + '</td>' +
                                '<td class="fze main-font text-center">' + (item.month || 'N/A') + '</td>' +
                                '<td class="fze main-font text-center fw-bold">' + (item.total_seats || 0) + '</td>' +
                                '<td class="fze main-font text-center">' + (item.filled_seats || 0) + '</td>' +
                                '<td class="fze main-font text-center">' + (available < 0 ? 0 : available) + '</td>' +
                                '</tr>'
                            );
                        });
                    } else {
                        tbody.html('');
                        empty.show();
                    }
                },
                error: function() {
                    tbody.html('<tr><td colspan="8" class="text-center fze text-danger py-4"><i class="bi bi-exclamation-triangle me-2"></i>Failed to load data.</td></tr>');
                }
            });
        }


        // ── Academics Old: Batch Schedule ──
        // Load courses by department for batch schedule
        // ── Old Batch: Department → Course (with duration for batch type auto-calculation) ──
        $(document).on('change', '#academics-old-batch-dept', function() {
            var dept = $(this).val();
            $('#academics-old-batch-course').html('<option value="">-- Select Department First --</option>');
            $('#academics-old-batch-type').val('');
            $('#academics-old-batch-months-selector').html('<p class="fze main-font text-muted mb-0">Select department, course, and session first</p>');
            $('#academics-old-batch-months-for-form').val('[]');
            if (!dept) return;
            var courseSelect = $('#academics-old-batch-course');
            courseSelect.html('<option value="">Loading...</option>');
            $.ajax({
                url: '{{ route("academics-old-fetch-courses-by-dept") }}',
                method: 'POST',
                data: { _token: '{{ csrf_token() }}', department: dept },
                success: function(res) {
                    var html = '<option value="">-- Select Course --</option>';
                    if (res.courses && res.courses.length > 0) {
                        $.each(res.courses, function(i, c) {
                            html += '<option value="' + (c.course || c.short_name) + '" data-duration="' + (c.duration || '') + '">' + (c.course || c.short_name || 'N/A') + '</option>';
                        });
                    } else {
                        html = '<option value="">-- No Courses Found --</option>';
                    }
                    courseSelect.html(html);
                },
                error: function() {
                    courseSelect.html('<option value="">-- Error Loading --</option>');
                }
            });
        });

        // ── Old Batch: Course change → reset session options ──
        // ── Old Batch: Course change → load sessions dynamically ──
        $(document).on('change', '#academics-old-batch-course', function() {
            refreshOldBatchSessionOptions();
        });
        $(document).on('focus', '#academics-old-batch-session', function() {
            refreshOldBatchSessionOptions();
        });
        $(document).on('change', '#academics-old-batch-session', function() {
            updateAcademicsOldBatchMonths();
        });

        function refreshOldBatchSessionOptions() {
            var course = $('#academics-old-batch-course').val();
            if (!course) {
                $('#academics-old-batch-session').html('<option value="">Choose Session</option>');
                return;
            }
            $('#academics-old-batch-session').html('<option value="">Loading sessions...</option>');
            $.get('{{ route("academics-old-fetch-sessions-for-batch") }}', { course: course }, function(data) {
                if (!Array.isArray(data)) {
                    $('#academics-old-batch-session').html('<option value="">No sessions available</option>');
                    return;
                }
                var opts = '<option value="">Choose Session</option>';
                $.each(data, function(i, s) {
                    opts += '<option value="' + s.session_name + '">' + s.session_name + '</option>';
                });
                if (opts === '<option value="">Choose Session</option>') {
                    opts = '<option value="">All sessions added for this course</option>';
                }
                $('#academics-old-batch-session').html(opts);
            }).fail(function() {
                $('#academics-old-batch-session').html('<option value="">Unable to load sessions</option>');
            });
        }

        // ── Old Batch: Auto-calculate batch months and type from course duration ──
        function updateAcademicsOldBatchMonths() {
            var course = $('#academics-old-batch-course').val();
            var session = $('#academics-old-batch-session').val();
            if (!course || !session) {
                $('#academics-old-batch-type').val('');
                $('#academics-old-batch-months-selector').html('<p class="fze main-font text-muted mb-0">Select course and session first</p>');
                $('#academics-old-batch-months-for-form').val('[]');
                return;
            }
            var duration = $('#academics-old-batch-course option:selected').data('duration') || '';
            var batchMonths = typeof calculateBatchMonths === 'function' ? calculateBatchMonths(duration) : [];
            var batchType = typeof getBatchType === 'function' ? getBatchType(duration) : '-';
            $('#academics-old-batch-type').val(batchType);
            renderOldBatchMonthsCheckboxes(batchMonths);
        }

        function renderOldBatchMonthsCheckboxes(months) {
            if (!months || months.length === 0) {
                $('#academics-old-batch-months-selector').html('<p class="fze main-font text-muted mb-0">No batch months available</p>');
                return;
            }
            var html = '';
            $.each(months, function(i, month) {
                html += '<div class="form-check form-check-inline">';
                html += '<input class="form-check-input old-batch-month-cb" type="checkbox" id="old-batch-month-' + month + '" value="' + month + '" checked>';
                html += '<label class="form-check-label fze main-font" for="old-batch-month-' + month + '">' + month + '</label>';
                html += '</div>';
            });
            $('#academics-old-batch-months-selector').html(html);
            updateOldBatchMonthsHidden();
            $(document).on('change', '.old-batch-month-cb', function() {
                updateOldBatchMonthsHidden();
            });
        }

        function updateOldBatchMonthsHidden() {
            var selected = [];
            $('.old-batch-month-cb:checked').each(function() {
                selected.push($(this).val());
            });
            $('#academics-old-batch-months-for-form').val(JSON.stringify(selected));
        }

        // ── Old Batch: Load table ──
        function loadAcademicsOldBatchSchedules() {
            var tbody = $('#academics-old-batch-tbody');
            var empty = $('#academics-old-batch-empty');
            tbody.html('<tr><td colspan="8" class="text-center fze py-3"><div class="spinner-border spinner-border-sm text-primary me-2"></div>Loading...</td></tr>');
            empty.hide();
            $.ajax({
                url: '{{ route("academics-old-fetch-batches") }}',
                type: 'GET',
                success: function(res) {
                    tbody.empty();
                    if (res.success && res.data && Object.keys(res.data).length > 0) {
                        var idx = 1;
                        $.each(res.data, function(key, item) {
                            var statusActive = item.status === 'active';
                            var statusBadge = statusActive ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Inactive</span>';
                            var firstRec = (item.records && item.records.length > 0) ? item.records[0] : {};
                            var toggleBtn = '<button class="btn btn-sm ' + (statusActive ? 'btn-success' : 'btn-danger') + ' shadow-none fze batch-old-toggle-status me-1" data-course="' + item.course + '" data-session="' + item.session + '" title="Click to toggle status"><i class="bi bi-toggle-on"></i></button>';
                            var editBtn = '<button class="btn btn-sm btn-outline-primary shadow-none fze academics-old-batch-edit-btn me-1" data-id="' + (firstRec.id || '') + '" data-dept="' + (item.department || '') + '" data-course="' + item.course + '" data-session="' + item.session + '" data-month="' + (firstRec.month || '') + '" data-status="' + (statusActive ? 'active' : 'inactive') + '"><i class="bi bi-pencil"></i></button>';
                            var deleteBtn = '<button class="btn btn-sm btn-outline-danger shadow-none fze academics-old-batch-delete-btn" data-course="' + item.course + '" data-session="' + item.session + '" title="Delete"><i class="bi bi-trash"></i></button>';
                            tbody.append(
                                '<tr>' +
                                '<td class="fze main-font text-center">' + (idx++) + '</td>' +
                                '<td class="fze main-font text-capitalize">' + (item.department || 'N/A') + '</td>' +
                                '<td class="fze main-font">' + (item.course || 'N/A') + '</td>' +
                                '<td class="fze main-font">' + (item.session || 'N/A') + '</td>' +
                                '<td class="fze main-font text-center">' + (item.batch_type || '-') + '</td>' +
                                '<td class="fze main-font">' + (item.batch_months || 'N/A') + '</td>' +
                                '<td class="fze main-font text-center">' + statusBadge + '</td>' +
                                '<td class="fze main-font text-center">' + toggleBtn + editBtn + deleteBtn + '</td>' +
                                '</tr>'
                            );
                        });
                    } else {
                        tbody.html('');
                        empty.show();
                    }
                },
                error: function() {
                    tbody.html('<tr><td colspan="8" class="text-center fze text-danger py-4"><i class="bi bi-exclamation-triangle me-2"></i>Failed to load data.</td></tr>');
                }
            });
        }

        $(document).on('click', '.nav-academics-old-timetable', function() { refreshOldDepartmentDropdowns(); loadAcademicsOldBatchSchedules(); });

        // ── Old Batch: Add Batch Form Submit (like academic batch) ──
        $(document).on('submit', '#academics-old-add-batch-form', function(e) {
            e.preventDefault();
            var $form = $(this);
            var formData = {
                'department': $('#academics-old-batch-dept').val(),
                'course': $('#academics-old-batch-course').val(),
                'session': $('#academics-old-batch-session').val(),
                'batch-months-for-form': $('#academics-old-batch-months-for-form').val(),
                '_token': '{{ csrf_token() }}'
            };
            if (!formData['course'] || !formData['session']) {
                $form.find('.academics-old-add-batch-result').html('<div class="alert alert-danger fze">Please select department, course, and session</div>');
                return;
            }
            var btn = $form.find('button[type="submit"]');
            btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span>');
            $.ajax({
                url: '{{ route("academics-old-add-batch") }}',
                method: 'POST',
                data: formData,
                success: function(r) {
                    $form.find('.academics-old-add-batch-result').html('<div class="alert alert-success fze alert-dismissible fade show"><strong>' + r.message + '</strong><button type="button" class="btn-close shadow-none" data-bs-dismiss="alert"></button></div>');
                    $form[0].reset();
                    $('#academics-old-batch-months-selector').html('<p class="fze main-font text-muted mb-0">Select department, course, and session first</p>');
                    $('#academics-old-batch-type').val('');
                    $('#academics-old-batch-months-for-form').val('[]');
                    loadAcademicsOldBatchSchedules();
                    setTimeout(function(){ $form.find('.alert').alert('close'); }, 3000);
                },
                error: function(xhr) {
                    var msg = 'Something went wrong.';
                    if (xhr.responseJSON && xhr.responseJSON.message) msg = xhr.responseJSON.message;
                    $form.find('.academics-old-add-batch-result').html('<div class="alert alert-danger fze alert-dismissible fade show"><strong>' + msg + '</strong><button type="button" class="btn-close shadow-none" data-bs-dismiss="alert"></button></div>');
                },
                complete: function() { btn.prop('disabled', false).html('<i class="bi bi-plus-circle me-1"></i>Add Batch'); }
            });
        });

        // ── Old Batch: Toggle Status (by course+session, like academic batch) ──
        $(document).on('click', '.batch-old-toggle-status', function() {
            var course = $(this).data('course');
            var session = $(this).data('session');
            var btn = $(this);
            btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span>');
            $.ajax({
                url: '{{ route("academics-old-toggle-batch-status") }}',
                method: 'PATCH',
                data: { _token: '{{ csrf_token() }}', course: course, session: session },
                success: function(res) {
                    if (res.status === 'success') {
                        loadAcademicsOldBatchSchedules();
                    }
                },
                error: function(xhr) {
                    btn.prop('disabled', false).html('<i class="bi bi-toggle-on"></i>');
                    var msg = 'Error toggling status';
                    if (xhr.responseJSON && xhr.responseJSON.message) msg = xhr.responseJSON.message;
                    alert(msg);
                }
            });
        });

        // ── Academics Old: Exam Held ──
        // Load courses by department for exam held
        // ── Old Exam Held: Cascade Logic (matches academic exam held) ──
        function ehOldResetFrom(step) {
            $('#academics-old-eh-filter-msg').html('');
            if (step <= 1) $('#academics-old-eh-course').html('<option value="">Choose Course</option>');
            if (step <= 2) $('#academics-old-eh-year-sem').html('<option value="">Choose Year / Sem</option>').prop('disabled', true);
            if (step <= 3) { $('#academics-old-eh-batch').html('<option value="">Choose Batch</option>'); }
        }

        $(document).on('change', '#academics-old-eh-dept', function() {
            var dept = $(this).val();
            ehOldResetFrom(1);
            if (!dept) return;
            $.ajax({
                url: '{{ route("academics-old-fetch-courses-by-dept") }}',
                method: 'POST',
                data: { _token: '{{ csrf_token() }}', department: dept },
                success: function(res) {
                    if (res.courses && res.courses.length > 0) {
                        $.each(res.courses, function(i, c) {
                            $('#academics-old-eh-course').append('<option value="' + (c.course || c.short_name) + '">' + (c.course || c.short_name) + '</option>');
                        });
                    } else {
                        $('#academics-old-eh-filter-msg').html('<div class="alert alert-info fze py-2 mb-0"><i class="bi bi-info-circle me-2"></i>No courses found for this department.</div>');
                    }
                },
                error: function() { $('#academics-old-eh-filter-msg').html('<div class="alert alert-danger fze py-2 mb-0"><i class="bi bi-exclamation-circle me-2"></i>Failed to load courses.</div>'); }
            });
        });

        $(document).on('change', '#academics-old-eh-course', function() {
            var dept = $('#academics-old-eh-dept').val(), course = $(this).val();
            ehOldResetFrom(2);
            if (!dept || !course) return;
            $.ajax({
                url: '{{ route("academics-old-exam-held-year-sems") }}',
                method: 'POST',
                data: { _token: '{{ csrf_token() }}', department: dept, course: course },
                success: function(res) {
                    if (res.status === 200 && res.options && res.options.length > 0) {
                        $('#academics-old-eh-year-sem').prop('disabled', false);
                        $.each(res.options, function(_, opt) {
                            $('#academics-old-eh-year-sem').append('<option value="' + opt.label + '" data-year="' + (opt.year || '') + '" data-sem="' + (opt.semester || '') + '">' + opt.label + '</option>');
                        });
                    } else {
                        $('#academics-old-eh-filter-msg').html('<div class="alert alert-warning fze py-2 mb-0"><i class="bi bi-exclamation-triangle me-2"></i>No syllabus found for this course. Please add subjects first.</div>');
                    }
                },
                error: function() { $('#academics-old-eh-filter-msg').html('<div class="alert alert-danger fze py-2 mb-0"><i class="bi bi-exclamation-circle me-2"></i>Failed to load year/semester options.</div>'); }
            });
        });

        $(document).on('change', '#academics-old-eh-year-sem, #academics-old-eh-session', function() {
            var course = $('#academics-old-eh-course').val(), session = $('#academics-old-eh-session').val(), yearSem = $('#academics-old-eh-year-sem').val();
            ehOldResetFrom(3);
            if (!course || !session || !yearSem) return;
            $.ajax({
                url: '{{ route("academics-old-get-batch-months") }}',
                method: 'GET',
                data: { course: course, session: session },
                success: function(res) {
                    if (res.success && res.batches && res.batches.length > 0) {
                        // Hide months that already have an exam held record for this course+session
                        // (compare trimmed + case-insensitive so formatting drift doesn't leak an added month)
                        var recorded = (res.exam_held_months || []).map(function(m) { return String(m).trim().toLowerCase(); });
                        var available = 0;
                        var opts = '<option value="">Choose Batch</option>';
                        $.each(res.batches, function(_, b) {
                            if (recorded.indexOf(String(b).trim().toLowerCase()) === -1) {
                                opts += '<option value="' + b + '">' + b + '</option>';
                                available++;
                            }
                        });
                        if (available === 0) {
                            $('#academics-old-eh-batch').html('<option value="">Choose Batch</option>');
                            $('#academics-old-eh-filter-msg').html('<div class="alert alert-success fze py-2 mb-0"><i class="bi bi-check-circle me-2"></i>All months added for this course &amp; session.</div>');
                        } else {
                            $('#academics-old-eh-batch').html(opts);
                        }
                    } else {
                        $('#academics-old-eh-filter-msg').html('<div class="alert alert-info fze py-2 mb-0"><i class="bi bi-info-circle me-2"></i>No batches found. Please configure batches first.</div>');
                    }
                },
                error: function() { $('#academics-old-eh-filter-msg').html('<div class="alert alert-danger fze py-2 mb-0"><i class="bi bi-exclamation-circle me-2"></i>Failed to load batches.</div>'); }
            });
        });

        // ── Old Exam Held: Load All Records ──
        function loadAcademicsOldExamHeld() {
            $.get('{{ route("academics-old-fetch-exam-held") }}', function(res) {
                if (res.data && res.data.length > 0) {
                    renderOldExamHeldRows(res.data);
                } else {
                    $('#academics-old-eh-saved-tbody').html('<tr><td colspan="10" class="text-center fze text-muted py-3">No saved records.</td></tr>');
                }
            }).fail(function() {
                $('#academics-old-eh-saved-tbody').html('<tr><td colspan="10" class="text-center fze text-danger py-3">Failed to load records.</td></tr>');
            });
        }

        function renderOldExamHeldRows(records) {
            var termNorm = { 'first year': '1st Year', '1st year': '1st Year', '1 year': '1st Year', '1st': '1st Year', '1': '1st Year', 'second year': '2nd Year', '2nd year': '2nd Year', '2 year': '2nd Year', '2nd': '2nd Year', '2': '2nd Year', 'third year': '3rd Year', '3rd year': '3rd Year', '3 year': '3rd Year', '3rd': '3rd Year', '3': '3rd Year' };
            var normTerm = function(t) { var s = String(t || '').trim(); return termNorm[s.toLowerCase()] || s; };
            var rows = '';
            $.each(records, function(i, row) {
                var yearSem = '';
                if (row.year || row.semester) {
                    yearSem = (normTerm(row.year) || '') + (row.semester ? ' - Sem ' + normTerm(row.semester) : '');
                } else {
                    yearSem = 'Final';
                }
                var pubDate = row.date_of_publication ? (row.date_of_publication.split('T')[0] || row.date_of_publication) : '';
                var issueDate = row.date_of_issue ? (row.date_of_issue.split('T')[0] || row.date_of_issue) : '';
                if (pubDate && pubDate.match(/^\d{4}-\d{2}-\d{2}$/)) {
                    var parts = pubDate.split('-');
                    var months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
                    pubDate = parts[2] + ' ' + months[parseInt(parts[1])-1] + ' ' + parts[0];
                }
                if (issueDate && issueDate.match(/^\d{4}-\d{2}-\d{2}$/)) {
                    var parts = issueDate.split('-');
                    var months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
                    issueDate = parts[2] + ' ' + months[parseInt(parts[1])-1] + ' ' + parts[0];
                }
                rows += '<tr>' +
                    '<td class="fze main-font text-center">' + (i+1) + '</td>' +
                    '<td class="fze main-font">' + (row.department || '') + '</td>' +
                    '<td class="fze main-font">' + (row.course || '') + '</td>' +
                    '<td class="fze main-font">' + yearSem + '</td>' +
                    '<td class="fze main-font">' + (row.session || '') + '</td>' +
                    '<td class="fze main-font">' + (row.batch || '\u2014') + '</td>' +
                    '<td class="fze main-font text-center">' + (row.exam_held || '') + '</td>' +
                    '<td class="fze main-font text-center">' + pubDate + '</td>' +
                    '<td class="fze main-font text-center">' + issueDate + '</td>' +
                    '<td class="text-center" style="white-space:nowrap;">' +
                        '<button class="btn btn-sm btn-primary shadow-none fze me-1 academics-old-exam-edit-btn" data-id="' + row.id + '" data-exam-held="' + (row.exam_held || '') + '" data-pub="' + (row.date_of_publication || '') + '" data-issue="' + (row.date_of_issue || '') + '" title="Edit"><i class="bi bi-pencil"></i></button>' +
                        '<button class="btn btn-sm btn-danger shadow-none fze academics-old-exam-delete-btn" data-id="' + row.id + '" title="Delete"><i class="bi bi-trash"></i></button>' +
                    '</td></tr>';
            });
            $('#academics-old-eh-saved-tbody').html(rows);
        }

        $(document).on('click', '.nav-academics-old-exam-held', function() { refreshOldDepartmentDropdowns(); loadAcademicsOldExamHeld(); });

        // ── Old Exam Held: Save ──
        $(document).on('click', '#academics-old-eh-save-btn', function() {
            var dept = $('#academics-old-eh-dept').val(), course = $('#academics-old-eh-course').val(),
                yearSem = $('#academics-old-eh-year-sem').val(), session = $('#academics-old-eh-session').val(),
                batch = $('#academics-old-eh-batch').val(), examHeld = $('#academics-old-eh-exam-held').val(),
                pubDate = $('#academics-old-eh-date-publication').val(), issueDate = $('#academics-old-eh-date-issue').val();
            var sel = $('#academics-old-eh-year-sem option:selected');
            var year = sel.data('year') || '', semester = sel.data('sem') || '';

            if (!dept || !course || !yearSem || !session || !batch || !examHeld || !pubDate || !issueDate) {
                $('#academics-old-eh-save-msg').html('<div class="alert alert-warning fze py-2 mb-0"><i class="bi bi-exclamation-triangle me-2"></i>Please fill all required fields.</div>');
                return;
            }

            var btn = $(this);
            btn.prop('disabled', true).html('<i class="bi bi-hourglass-split me-1"></i>Saving...');
            $('#academics-old-eh-save-msg').html('');
            $.ajax({
                url: '{{ route("academics-old-add-exam-held") }}',
                method: 'POST',
                contentType: 'application/json',
                data: JSON.stringify({ _token: '{{ csrf_token() }}', department: dept, course: course,
                    year: year, semester: semester, session: session, batch: batch,
                    exam_held: examHeld,
                    date_of_publication: pubDate,
                    date_of_issue: issueDate }),
                success: function(r) {
                    btn.prop('disabled', false).html('<i class="bi bi-save me-1"></i>Save Exam Held');
                    if (r.status === 'success') {
                        $('#academics-old-eh-save-msg').html('<div class="alert alert-success fze py-2 mb-0"><i class="bi bi-check-circle me-2"></i>' + (r.message || 'Saved successfully!') + '</div>');
                        setTimeout(function() { $('#academics-old-eh-save-msg').html(''); }, 3000);
                        loadAcademicsOldExamHeld();
                        // Reset the whole form after a successful save
                        ehOldResetFrom(1);
                        $('#academics-old-eh-dept').val('');
                        $('#academics-old-eh-session').val('');
                        $('#academics-old-eh-exam-held').val('');
                        $('#academics-old-eh-date-publication').val('');
                        $('#academics-old-eh-date-issue').val('');
                    }
                },
                error: function(xhr) {
                    btn.prop('disabled', false).html('<i class="bi bi-save me-1"></i>Save Exam Held');
                    var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Save failed.';
                    $('#academics-old-eh-save-msg').html('<div class="alert alert-danger fze py-2 mb-0"><i class="bi bi-exclamation-circle me-2"></i>' + msg + '</div>');
                }
            });
        });

        // ── Old Exam Held: Edit ──
        $(document).on('click', '.academics-old-exam-edit-btn', function() {
            var id = $(this).data('id'), examHeld = $(this).data('exam-held'),
                  pub = $(this).data('pub'), issue = $(this).data('issue');
            $('#academics-old-eh-edit-id').val(id);
            $('#academics-old-eh-edit-exam-held').val(examHeld);
            $('#academics-old-eh-edit-date-publication').val(pub);
            $('#academics-old-eh-edit-date-issue').val(issue);
            $('#academics-old-eh-edit-modal').modal('show');
        });

        $(document).on('submit', '#academics-old-eh-edit-form', function(e) {
            e.preventDefault();
            var id = $('#academics-old-eh-edit-id').val();
            var btn = $(this).find('button[type="submit"]');
            btn.prop('disabled', true).html('<i class="bi bi-hourglass-split me-1"></i>Updating...');
            $.ajax({
                url: '{{ url("academics-old/exam-held") }}/' + id,
                method: 'PATCH',
                contentType: 'application/json',
                data: JSON.stringify({
                    _token: '{{ csrf_token() }}',
                    exam_held: $('#academics-old-eh-edit-exam-held').val(),
                    date_of_publication: $('#academics-old-eh-edit-date-publication').val(),
                    date_of_issue: $('#academics-old-eh-edit-date-issue').val()
                }),
                success: function(r) {
                    btn.prop('disabled', false).html('<i class="bi bi-check-lg me-1"></i>Update');
                    if (r.status === 'success') {
                        $('#academics-old-eh-edit-modal').modal('hide');
                        $('#academics-old-eh-save-msg').html('<div class="alert alert-success fze py-2 mb-0"><i class="bi bi-check-circle me-2"></i>Updated successfully!</div>');
                        setTimeout(function() { $('#academics-old-eh-save-msg').html(''); }, 3000);
                        loadAcademicsOldExamHeld();
                    }
                },
                error: function(xhr) {
                    btn.prop('disabled', false).html('<i class="bi bi-check-lg me-1"></i>Update');
                    var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Update failed.';
                    alert(msg);
                }
            });
        });

        // ── Old Exam Held: Delete ──
        $(document).on('click', '.academics-old-exam-delete-btn', function() {
            if (!confirm('Delete this entry?')) return;
            var id = $(this).data('id'), btn = $(this);
            btn.prop('disabled', true);
            $.ajax({
                url: '{{ url("academics-old/exam-held") }}/' + id,
                method: 'DELETE',
                data: { _token: '{{ csrf_token() }}' },
                success: function(r) {
                    if (r.status === 'success') {
                        btn.closest('tr').fadeOut(300, function() { $(this).remove(); });
                        loadAcademicsOldExamHeld();
                    }
                },
                error: function() { btn.prop('disabled', false); alert('Delete failed.'); }
            });
        });

        // ═══════════════════════════════════════════════════════════════
        // ACADEMICS OLD - EDIT / DELETE HANDLERS
        // ═══════════════════════════════════════════════════════════════

        // ── SESSION: Edit ──
        $(document).on('click', '.academics-old-session-edit-btn', function() {
            var btn = $(this);
            $('#edit-session-old-id').val(btn.data('id'));
            $('#edit-session-old-name').val(btn.data('name'));
            $('#edit-session-old-start').val(formatDateForDisplay(btn.data('start')));
            $('#edit-session-old-end').val(formatDateForDisplay(btn.data('end')));
            $('.edit-session-old-result').empty();
            $('#edit-session-old-modal').modal('show');
        });

        // ── SESSION: Delete ──
        $(document).on('click', '.academics-old-session-delete-btn', function() {
            if (!confirm('Delete this session? This cannot be undone.')) return;
            var id = $(this).data('id');
            $.ajax({
                url: '{{ url("academics-old/session") }}/' + id,
                method: 'DELETE',
                data: { _token: '{{ csrf_token() }}' },
                success: function() { loadAcademicsOldSessions(); },
                error: function() { alert('Failed to delete session.'); }
            });
        });

        // ── BATCH SCHEDULE: Edit ──
        $(document).on('click', '.academics-old-batch-edit-btn', function() {
            var btn = $(this);
            $('#edit-batch-old-id').val(btn.data('id'));
            $('#edit-batch-old-dept').val(btn.data('dept'));
            $('#edit-batch-old-course').val(btn.data('course'));
            $('#edit-batch-old-session').val(btn.data('session'));
            $('#edit-batch-old-month').val(btn.data('month'));
            $('#edit-batch-old-status').val(btn.data('status'));
            $('.edit-batch-old-result').empty();
            $('#edit-batch-old-modal').modal('show');
        });

        $(document).on('submit', '#edit-batch-old-form', function(e) {
            e.preventDefault();
            var id = $('#edit-batch-old-id').val();
            var $form = $(this);
            var btn = $form.find('button[type="submit"]');
            btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span>');
            $.ajax({
                url: '{{ url("academics-old/batches") }}/' + id,
                method: 'PATCH',
                data: $form.serialize(),
                success: function(r) {
                    $('#edit-batch-old-modal').modal('hide');
                    loadAcademicsOldBatchSchedules();
                },
                error: function(xhr) {
                    var msg = 'Something went wrong.';
                    if (xhr.responseJSON && xhr.responseJSON.message) msg = xhr.responseJSON.message;
                    $form.find('.edit-batch-old-result').html('<div class="alert alert-danger fze alert-dismissible fade show"><strong>' + msg + '</strong><button type="button" class="btn-close shadow-none" data-bs-dismiss="alert"></button></div>');
                },
                complete: function() { btn.prop('disabled', false).html('<i class="bi bi-save me-1"></i>Update'); }
            });
        });

        // ── BATCH SCHEDULE: Delete ──
        $(document).on('click', '.academics-old-batch-delete-btn', function() {
            if (!confirm('Delete this batch schedule?')) return;
            var btn = $(this);
            var course = btn.data('course');
            var session = btn.data('session');
            btn.prop('disabled', true);
            $.ajax({
                url: '{{ route("academics-old-delete-batch") }}',
                method: 'DELETE',
                data: { _token: '{{ csrf_token() }}', course: course, session: session },
                success: function() {
                    btn.prop('disabled', false);
                    loadAcademicsOldBatchSchedules(); // silently refresh via view API, no page reload
                },
                error: function() {
                    btn.prop('disabled', false);
                    alert('Failed to delete.');
                }
            });
        });

        // ── Old Occupied: Department → Course ──
        $(document).on('change', '#academics-old-occ-dept', function() {
            var dept = $(this).val();
            $('#academics-old-occ-course').html('<option value="">Choose Course</option>');
            $('#academics-old-occ-session').html('<option value="">Choose Department & Course First</option>');
            $('#academics-old-occ-year').html('<option value="">Select Session First</option>');
            $('#academics-old-occ-month').html('<option value="">Select Course & Session First</option>');
            $('.old-seat-availability-msg').text('');
            if (!dept) return;
            $.ajax({
                url: '{{ route("academics-old-fetch-courses-by-dept") }}',
                method: 'POST',
                data: { _token: '{{ csrf_token() }}', department: dept },
                success: function(res) {
                    $('#academics-old-occ-course').html('<option value="">Choose Course</option>');
                    if (res.courses && res.courses.length > 0) {
                        $.each(res.courses, function(i, c) {
                            $('#academics-old-occ-course').append('<option value="' + (c.course || c.short_name) + '">' + (c.course || c.short_name) + '</option>');
                        });
                    }
                }
            });
        });

        // ── Old Occupied: Course → Load Sessions ──
        $(document).on('change', '#academics-old-occ-course', function() {
            var course = $(this).val();
            var $s = $('#academics-old-occ-session');
            $s.html('<option value="">Loading sessions...</option>');
            $('#academics-old-occ-year').html('<option value="">Select Session First</option>');
            $('#academics-old-occ-month').html('<option value="">Select Course & Session First</option>');
            $('.old-seat-availability-msg').text('');
            if (!course) {
                $s.html('<option value="">Choose Department & Course First</option>');
                return;
            }
            $.get('{{ route("academics-old-fetch-sessions-for-batch") }}', { course: course, source: 'occupied' }, function(data) {
                if (!Array.isArray(data) || data.length === 0) {
                    $s.html('<option value="">All sessions added for this course</option>');
                    return;
                }
                var opts = '<option value="">Choose Session</option>';
                $.each(data, function(i, s) {
                    opts += '<option value="' + s.session_name + '">' + s.session_name + '</option>';
                });
                if (opts === '<option value="">Choose Session</option>') {
                    opts = '<option value="">All sessions added for this course</option>';
                }
                $s.html(opts);
            }).fail(function() {
                $s.html('<option value="">Unable to load sessions</option>');
            });
        });

        // ── Old Occupied: Session → Populate Year from session name ──
        $(document).on('change', '#academics-old-occ-session', function() {
            var session = $(this).val();
            var yrHtml = '<option value="">Choose Year</option>';
            if (session) {
                var parts = session.split('-');
                // Expand abbreviated years: "2024-25" → "2024", "2025"
                var base = '';
                $.each(parts, function(i, p) { p = p.trim(); if (/^\d{4}$/.test(p)) { base = p; } });
                $.each(parts, function(i, p) {
                    p = instExpandSessionYear(p, base);
                    if (/^\d{4}$/.test(p)) {
                        yrHtml += '<option value="' + p + '">' + p + '</option>';
                    }
                });
            }
            if (yrHtml === '<option value="">Choose Year</option>') {
                yrHtml = '<option value="">Select Session First</option>';
            }
            $('#academics-old-occ-year').html(yrHtml);
            loadOldOccupiedBatchMonths();
        });

        // ── Old Occupied: Course/Session → Load Months from Batch Data ──
        function loadOldOccupiedBatchMonths() {
            var department = $('#academics-old-occ-dept').val();
            var course = $('#academics-old-occ-course').val();
            var session = $('#academics-old-occ-session').val();
            if (!department || !course || !session) {
                $('#academics-old-occ-month').html('<option value="">Select Course & Session First</option>');
                return;
            }
            $('#academics-old-occ-month').html('<option value="">Loading months...</option>');
            $.get('{{ route("academics-old-get-batch-months") }}', { department: department, course: course, session: session }, function(res) {
                if (res.success && res.batches && res.batches.length > 0) {
                    var configured = res.configured_months || [];
                    var opts = '<option value="">Select Month</option>';
                    $.each(res.batches, function(i, m) {
                        // Hide months that are already configured in occupied_old
                        if (configured.indexOf(m) === -1) {
                            opts += '<option value="' + m + '">' + m + '</option>';
                        }
                    });
                    // If after removing configured months, none remain
                    if (opts === '<option value="">Select Month</option>') {
                        opts = '<option value="">All months added for this session</option>';
                    }
                    $('#academics-old-occ-month').html(opts);
                } else {
                    $('#academics-old-occ-month').html('<option value="">No batch months configured</option>');
                }
            }).fail(function() {
                $('#academics-old-occ-month').html('<option value="">Error loading months</option>');
            });
        }

        // ── Old Occupied: Live Seat Availability Check ──
        $(document).on('change', '#academics-old-occ-course, #academics-old-occ-session, #academics-old-occ-month', function() {
            var course  = $('#academics-old-occ-course').val();
            var session = $('#academics-old-occ-session').val();
            var month   = $('#academics-old-occ-month').val();
            var $msg    = $('.old-seat-availability-msg');
            if (!course) { $msg.text(''); return; }
            $.get('{{ route("academics-old-check-seat") }}', { course: course, session: session, month: month }, function(r) {
                if (r.total === null) {
                    $msg.removeClass('text-danger text-success text-warning').addClass('text-muted').text(r.message);
                } else if (r.is_full) {
                    $msg.removeClass('text-muted text-success text-warning').addClass('text-danger').text('\u26A0 ' + r.message);
                } else if (r.available <= Math.ceil(r.total * 0.1)) {
                    $msg.removeClass('text-muted text-success text-danger').addClass('text-warning').text('\u26A1 Only ' + r.available + ' seat(s) left of ' + r.total);
                } else {
                    $msg.removeClass('text-muted text-danger text-warning').addClass('text-success').text('\u2713 ' + r.available + ' of ' + r.total + ' seat(s) available');
                }
            });
        });

        // ── Old Occupied: Submit Form ──
        $(document).on('submit', '#academics-old-add-occupied-form', function(e) {
            e.preventDefault();
            var $result = $('.academics-old-add-occupied-result');
            $.ajax({
                url: '{{ route("academics-old-add-occupied") }}',
                method: 'POST',
                data: $(this).serialize(),
                success: function(r) {
                    if (r.status === 'success') {
                        $result.html('<div class="alert alert-success alert-dismissible fade show fze"><strong>' + r.message + '</strong><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>');
                        $('#academics-old-add-occupied-form')[0].reset();
                        $('#academics-old-occ-course').html('<option value="">Choose Department First</option>');
                        $('#academics-old-occ-year').html('<option value="">Select Session First</option>');
                        $('#academics-old-occ-month').html('<option value="">Select Course & Session First</option>');
                        $('.old-seat-availability-msg').text('');
                        loadAcademicsOldOccupied();
                        setTimeout(function(){ $result.find('.alert').alert('close'); }, 3000);
                    }
                },
                error: function(xhr) {
                    var msg = xhr.responseJSON ? (xhr.responseJSON.message || JSON.stringify(xhr.responseJSON.errors || {})) : 'An error occurred.';
                    $result.html('<div class="alert alert-danger alert-dismissible fade show fze"><strong>' + msg + '</strong><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>');
                }
            });
        });

        // ── Old Occupied: Filters + Refresh ──
        $(document).on('change', '#academics-old-occ-dept-filter, #academics-old-occ-session-filter', function() {
            loadAcademicsOldOccupied();
        });
        $(document).on('click', '#academics-old-occ-refresh-btn', function() {
            loadAcademicsOldOccupied();
        });

        // ── Old Occupied: Load Table ──
        function loadAcademicsOldOccupied() {
            var dept    = $('#academics-old-occ-dept-filter').val();
            var session = $('#academics-old-occ-session-filter').val();
            var tbody = $('#academics-old-occ-tbody');
            var empty = $('#academics-old-occ-empty');
            tbody.html('<tr><td colspan="11" class="text-center fze py-3">Loading...</td></tr>');
            empty.hide();
            $.get('{{ route("academics-old-fetch-occupied") }}', { department: dept, session: session }, function(r) {
                tbody.empty();
                if (r.status == 200 && r.data.length) {
                    $.each(r.data, function(i, item) {
                        var statusBadge = item.is_full
                            ? '<span class="badge bg-danger fze">Full</span>'
                            : (item.available <= Math.ceil(item.total_seats * 0.1)
                                ? '<span class="badge bg-warning text-dark fze">Almost Full</span>'
                                : '<span class="badge bg-success fze">Available</span>');
                        var editBtn = '<button class="btn btn-sm btn-primary shadow-none border-0 fze academics-old-occ-edit-btn me-1" data-id="' + item.id + '" data-dept="' + item.department + '" data-course="' + item.course + '" data-session="' + item.session + '" data-year="' + (item.year || '') + '" data-month="' + item.month + '" data-total="' + item.total_seats + '" data-filled="' + (item.filled_seats || 0) + '"><i class="bi bi-pencil"></i></button>';
                        var deleteBtn = '<button class="btn btn-sm btn-danger shadow-none border-0 fze academics-old-occ-delete-btn" data-id="' + item.id + '"><i class="bi bi-trash"></i></button>';
                        tbody.append(
                            '<tr>' +
                            '<td class="text-center fze">' + (i + 1) + '</td>' +
                            '<td class="text-capitalize fze">' + item.department + '</td>' +
                            '<td class="text-capitalize fze">' + item.course + '</td>' +
                            '<td class="text-capitalize fze">' + item.session + '</td>' +
                            '<td class="text-center fze">' + (item.year || '-') + '</td>' +
                            '<td class="text-capitalize fze">' + item.month + '</td>' +
                            '<td class="text-center fze fw-bold">' + item.total_seats + '</td>' +
                            '<td class="text-center fze">' + item.occupied + '</td>' +
                            '<td class="text-center fze fw-bold ' + (item.is_full ? 'text-danger' : 'text-success') + '">' + item.available + '</td>' +
                            '<td class="text-center">' + statusBadge + '</td>' +
                            '<td class="text-center">' + editBtn + deleteBtn + '</td>' +
                            '</tr>'
                        );
                    });
                } else {
                    tbody.html('');
                    empty.show();
                }
            }).fail(function() {
                tbody.html('<tr><td colspan="11" class="text-center fze text-danger py-4"><i class="bi bi-exclamation-triangle me-2"></i>Failed to load data.</td></tr>');
            });
        }

        // ── Old Occupied: Edit Button ──
        $(document).on('click', '.academics-old-occ-edit-btn', function() {
            var btn = $(this);
            $('#edit-occupied-old-id').val(btn.data('id'));
            $('#edit-occupied-old-dept').val(btn.data('dept'));
            $('#edit-occupied-old-course').val(btn.data('course'));
            $('#edit-occupied-old-session').val(btn.data('session'));
            $('#edit-occupied-old-year').val(btn.data('year'));
            $('#edit-occupied-old-month').val(btn.data('month'));
            $('#edit-occupied-old-total').val(btn.data('total'));
            $('#edit-occupied-old-filled').val(btn.data('filled'));
            $('.edit-occupied-old-result').empty();
            $('#edit-occupied-old-modal').modal('show');
        });

        // ── Old Occupied: Edit Form Submit ──
        $(document).on('submit', '#edit-occupied-old-form', function(e) {
            e.preventDefault();
            var id = $('#edit-occupied-old-id').val();
            var $form = $(this);
            var btn = $form.find('button[type="submit"]');
            btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span>');
            $.ajax({
                url: '{{ url("academics-old/occupied") }}/' + id,
                method: 'PATCH',
                data: $form.serialize(),
                success: function(r) {
                    $('#edit-occupied-old-modal').modal('hide');
                    loadAcademicsOldOccupied();
                },
                error: function(xhr) {
                    var msg = 'Something went wrong.';
                    if (xhr.responseJSON && xhr.responseJSON.message) msg = xhr.responseJSON.message;
                    $form.find('.edit-occupied-old-result').html('<div class="alert alert-danger fze alert-dismissible fade show"><strong>' + msg + '</strong><button type="button" class="btn-close shadow-none" data-bs-dismiss="alert"></button></div>');
                },
                complete: function() { btn.prop('disabled', false).html('<i class="bi bi-save me-1"></i>Update'); }
            });
        });

        // ── Old Occupied: Delete ──
        $(document).on('click', '.academics-old-occ-delete-btn', function() {
            if (!confirm('Delete this occupied record?')) return;
            var id = $(this).data('id');
            $.ajax({
                url: '{{ url("academics-old/occupied") }}/' + id,
                method: 'DELETE',
                data: { _token: '{{ csrf_token() }}' },
                success: function() { loadAcademicsOldOccupied(); },
                error: function() { alert('Failed to delete.'); }
            });
        });

        // ── Load old occupied on nav click ──
        $(document).on('click', '.nav-academics-old-occupied', function() { refreshOldDepartmentDropdowns(); loadAcademicsOldOccupied(); });

        // ── EXAM HELD: Edit ──

        // ═══════════════════════════════════════════════════════════════
        // ACADEMICS 22-26 - CENTER FEE (ADD + VIEW)
        // ═══════════════════════════════════════════════════════════════
        // OLD ACADEMIC — CENTER FEE (ADD SECTION)
        // ===================================================================

        // Add Old Center Fee state: selected dept, saved fees (fetched once per dept),
        // and any unsaved edits captured when navigating between pages.
        let lastOcf226AddDept = '';
        let ocf226AddFeesCache = {};        // dept -> { course: feeRow }
        let ocf226AddPendingEdit = {};      // dept -> { course: {old1, old2, old3, newfee, consultant} }
        let ocf226AddCourses = [];          // courses of the current dept (cached for pagination)
        let ocf226AddPage = 1;              // current page (1-based)
        let ocf226AddLoadToken = 0;         // guards against stale AJAX responses
        const OCF226_PAGE_SIZE = 10;        // rows per page

        // Capture any unsaved fee inputs on the current page before re-render.
        function cacheOcf226AddPageEdits(dept) {
            if (!dept || !ocf226AddPendingEdit[dept]) ocf226AddPendingEdit[dept] = {};
            $('#ocf226-add-tbody tr').each(function () {
                const course = $(this).data('course');
                if (!course) return;
                ocf226AddPendingEdit[dept][course] = {
                    old1: $(this).find('.ocf226-old-fee1').val(),
                    old2: $(this).find('.ocf226-old-fee2').val(),
                    old3: $(this).find('.ocf226-old-fee3').val(),
                    newfee: $(this).find('.ocf226-new-fee').val(),
                    consultant: $(this).find('.ocf226-consultant-fee').val()
                };
            });
        }

        // Shared client-side pagination bar: "Showing X–Y of N" + « prev, windowed
        // page numbers, next ». No-op if the container is missing or only 1 page.
        function renderOcf226Pagination(containerSel, totalPages, currentPage, start, shown, total, linkClass) {
            const $bar = $(containerSel);
            if (!$bar.length) return;
            if (!total || totalPages <= 1) { $bar.empty(); return; }

            let html = '<span class="fze main-font me-3">Showing ' + (start + 1) + '–' + (start + shown) + ' of ' + total + '</span>';
            html += '<ul class="pagination pagination-sm mb-0">';
            html += '<li class="page-item ' + (currentPage === 1 ? 'disabled' : '') + '">'
                  + '<a href="javascript:void(0)" class="page-link ' + linkClass + ' shadow-none" data-page="' + (currentPage - 1) + '">&laquo;</a></li>';

            let from = Math.max(1, currentPage - 3);
            let to = Math.min(totalPages, from + 6);
            from = Math.max(1, to - 6);
            for (let p = from; p <= to; p++) {
                html += '<li class="page-item ' + (p === currentPage ? 'active' : '') + '">'
                      + '<a href="javascript:void(0)" class="page-link ' + linkClass + ' shadow-none" data-page="' + p + '">' + p + '</a></li>';
            }

            html += '<li class="page-item ' + (currentPage === totalPages ? 'disabled' : '') + '">'
                  + '<a href="javascript:void(0)" class="page-link ' + linkClass + ' shadow-none" data-page="' + (currentPage + 1) + '">&raquo;</a></li>';
            html += '</ul>';
            $bar.html(html);
        }

        function loadOcf226AddTable(dept) {
            if (!dept) {
                $('#ocf226-add-table-wrapper').hide();
                $('#ocf226-add-empty').hide();
                return;
            }

            // Fetch courses of this department once (cached for instant pagination).
            const fetchOcf226AddCourses = function (deptName) {
                const token = ++ocf226AddLoadToken;
                $.ajax({
                    url: "{{ route('academics-22-26-fetch-courses-by-dept') }}",
                    method: 'POST',
                    data: { _token: '{{ csrf_token() }}', department: deptName },
                    success: function (res) {
                        if (token !== ocf226AddLoadToken) return; // stale response
                        ocf226AddCourses = res.courses || [];
                        renderOcf226AddPage(deptName);
                    },
                    error: function () {
                        $('#ocf226-add-table-wrapper').hide();
                        $('#ocf226-add-empty').show();
                    }
                });
            };

            // Fetch existing fees once per department to pre-fill inputs
            const fetchFees = function (feeRes) {
                const existingFees = {};
                if (feeRes.data) {
                    feeRes.data.forEach(f => { existingFees[f.course] = f; });
                }
                ocf226AddFeesCache[dept] = existingFees;
                fetchOcf226AddCourses(dept);
            };

            if (ocf226AddFeesCache[dept]) {
                fetchOcf226AddCourses(dept);
            } else {
                $.get("{{ route('academics-22-26-center-fees-fetch') }}", { department: dept }, fetchFees);
            }
        }

        // Render only the current page (OCF226_PAGE_SIZE rows) of the dept's course
        // table, with continuous serial numbers and a pagination bar.
        function renderOcf226AddPage(dept) {
            if (dept !== lastOcf226AddDept) return; // stale render guard
            if (ocf226AddCourses.length === 0) {
                $('#ocf226-add-table-wrapper').hide();
                $('#ocf226-add-empty').show();
                $('#ocf226-add-pagination').empty();
                return;
            }

            const total = ocf226AddCourses.length;
            const totalPages = Math.max(1, Math.ceil(total / OCF226_PAGE_SIZE));
            if (ocf226AddPage > totalPages) ocf226AddPage = totalPages;
            if (ocf226AddPage < 1) ocf226AddPage = 1;

            const start = (ocf226AddPage - 1) * OCF226_PAGE_SIZE;
            const pageCourses = ocf226AddCourses.slice(start, start + OCF226_PAGE_SIZE);
            const existingFees = ocf226AddFeesCache[dept] || {};
            const pendingEdits = ocf226AddPendingEdit[dept] || {};

            let rows = '';
            pageCourses.forEach(function (c, idx) {
                const index = start + idx + 1; // continuous serial across pages
                const courseName = c.course;
                const existing = existingFees[courseName] || {};
                // Pending (unsaved) edits override the saved fee values
                const pending = pendingEdits[courseName] || {};
                const v1 = pending.old1 !== undefined ? pending.old1 : (existing.old_fee1 ?? 0);
                const v2 = pending.old2 !== undefined ? pending.old2 : (existing.old_fee2 ?? 0);
                const v3 = pending.old3 !== undefined ? pending.old3 : (existing.old_fee3 ?? 0);
                const vn = pending.newfee !== undefined ? pending.newfee : (existing.new_fee ?? 0);
                const vc = pending.consultant !== undefined ? pending.consultant : (existing.consultant_fee ?? 0);
                rows += `
                            <tr data-course="${courseName}" data-department="${dept}">
                                <td class="fze text-center align-middle">${index}</td>
                                <td class="fze main-font text-capitalize align-middle">${courseName}</td>
                                <td><input type="number" class="form-control shadow-none fze main-font ocf226-old-fee1 text-center" min="0" step="0.01" value="${v1}" placeholder="0"></td>
                                <td><input type="number" class="form-control shadow-none fze main-font ocf226-old-fee2 text-center" min="0" step="0.01" value="${v2}" placeholder="0"></td>
                                <td><input type="number" class="form-control shadow-none fze main-font ocf226-old-fee3 text-center" min="0" step="0.01" value="${v3}" placeholder="0"></td>
                                <td><input type="number" class="form-control shadow-none fze main-font ocf226-new-fee text-center" min="0" step="0.01" value="${vn}" placeholder="0"></td>
                                <td><input type="number" class="form-control shadow-none fze main-font ocf226-consultant-fee text-center" min="0" step="0.01" value="${vc}" placeholder="0"></td>
                                <td class="text-center align-middle">
                                    <button class="btn btn-sm text-white fze ocf226-row-save-btn" style="background-color:#7a0202;" data-course="${courseName}" data-dept="${dept}">
                                        <i class="bi bi-save me-1"></i>Save
                                    </button>
                                </td>
                            </tr>`;
            });

            $('#ocf226-add-tbody').html(rows);
            $('#ocf226-add-table-wrapper').show();
            $('#ocf226-add-empty').hide();
            renderOcf226Pagination('#ocf226-add-pagination', totalPages, ocf226AddPage, start, pageCourses.length, total, 'ocf226-add-page-link');
        }

        // Cache edits live as the user types so unsaved values survive pagination
        // and department switches (Save All collects them from every page).
        $(document).on('input', '#ocf226-add-tbody .ocf226-old-fee1, #ocf226-add-tbody .ocf226-old-fee2, #ocf226-add-tbody .ocf226-old-fee3, #ocf226-add-tbody .ocf226-new-fee, #ocf226-add-tbody .ocf226-consultant-fee', function () {
            const row = $(this).closest('tr');
            const course = row.data('course');
            const dept = row.data('department');
            if (!course || !dept) return;
            if (!ocf226AddPendingEdit[dept]) ocf226AddPendingEdit[dept] = {};
            ocf226AddPendingEdit[dept][course] = {
                old1: row.find('.ocf226-old-fee1').val(),
                old2: row.find('.ocf226-old-fee2').val(),
                old3: row.find('.ocf226-old-fee3').val(),
                newfee: row.find('.ocf226-new-fee').val(),
                consultant: row.find('.ocf226-consultant-fee').val()
            };
        });

        // Add-section pagination navigation
        $(document).on('click', '.ocf226-add-page-link', function (e) {
            e.preventDefault();
            const p = parseInt($(this).data('page'), 10);
            const totalPages = Math.max(1, Math.ceil(ocf226AddCourses.length / OCF226_PAGE_SIZE));
            if (isNaN(p) || p < 1 || p > totalPages || p === ocf226AddPage) return;
            cacheOcf226AddPageEdits(lastOcf226AddDept); // keep any visible unsaved edits
            ocf226AddPage = p;
            renderOcf226AddPage(lastOcf226AddDept);
        });

        // Populate the add-section department dropdown, preserving the previous
        // selection so navigating away and back doesn't reset the admin's state.
        function loadOcf226AddDepartments() {
            const prev = $('#ocf226-add-department').val();
            $.get('{{ route("academics-22-26-fetch-departments") }}', function(res) {
                if (res && res.length > 0) {
                    var html = '<option value="">-- Select Department --</option>';
                    $.each(res, function(i, item) {
                        if (item.department) {
                            html += '<option value="' + item.department + '">' + item.department + '</option>';
                        }
                    });
                    $('#ocf226-add-department').html(html).val(prev);
                }
            });
        }

        // Load courses for selected department (page 1) and pre-fill existing fee data
        $('#ocf226-add-department').on('change', function () {
            const dept = $(this).val();
            if (lastOcf226AddDept && dept !== lastOcf226AddDept) {
                // Preserve unsaved edits from the previous department
                cacheOcf226AddPageEdits(lastOcf226AddDept);
            }
            lastOcf226AddDept = dept;
            ocf226AddPage = 1;
            ocf226AddCourses = [];
            loadOcf226AddTable(dept);
        });

        // Low-level save routine shared by row save and Save All.
        // feeData: { old1, old2, old3, newfee, consultant }
        function saveOcf226FeeData(dept, course, feeData, btn, onComplete, silent) {
            if (btn) btn.prop('disabled', true).html('<i class="bi bi-hourglass-split"></i>');

            $.ajax({
                url: "{{ route('academics-22-26-center-fees-save') }}",
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    department: dept,
                    course: course,
                    old_fee1: feeData.old1,
                    old_fee2: feeData.old2,
                    old_fee3: feeData.old3,
                    new_fee: feeData.newfee,
                    consultant_fee: feeData.consultant
                },
                success: function () {
                    if (ocf226AddPendingEdit[dept] && ocf226AddPendingEdit[dept][course]) {
                        delete ocf226AddPendingEdit[dept][course];
                    }
                    // Keep the fees cache fresh so a re-render (e.g. after paging)
                    // shows the just-saved values.
                    if (!ocf226AddFeesCache[dept]) ocf226AddFeesCache[dept] = {};
                    ocf226AddFeesCache[dept][course] = {
                        old_fee1: feeData.old1,
                        old_fee2: feeData.old2,
                        old_fee3: feeData.old3,
                        new_fee: feeData.newfee,
                        consultant_fee: feeData.consultant
                    };
                    if (btn) {
                        btn.prop('disabled', false).html('<i class="bi bi-check-lg me-1"></i>Saved');
                        const row = btn.closest('tr');
                        if (row.length) {
                            row.addClass('table-success');
                            setTimeout(() => { row.removeClass('table-success'); btn.html('<i class="bi bi-save me-1"></i>Save'); }, 2000);
                        }
                    }
                    if (!silent) showLiveToast('success', 'Old Center Fee', 'Saved for ' + course);
                    if (onComplete) onComplete(true);
                },
                error: function (xhr) {
                    if (btn) btn.prop('disabled', false).html('<i class="bi bi-save me-1"></i>Save');
                    const msg = xhr.responseJSON?.message || 'Error saving fee.';
                    if (!silent) showLiveToast('danger', 'Error', msg);
                    if (onComplete) onComplete(false, msg);
                }
            });
        }

        // Save single row
        $(document).on('click', '.ocf226-row-save-btn', function () {
            const btn = $(this);
            const row = btn.closest('tr');
            const dept = row.data('department');
            const course = row.data('course');
            const feeData = {
                old1: row.find('.ocf226-old-fee1').val(),
                old2: row.find('.ocf226-old-fee2').val(),
                old3: row.find('.ocf226-old-fee3').val(),
                newfee: row.find('.ocf226-new-fee').val(),
                consultant: row.find('.ocf226-consultant-fee').val()
            };
            saveOcf226FeeData(dept, course, feeData, btn, null, false);
        });

        // Save All — persists every course that has unsaved edits
        $('#ocf226-save-all-btn').on('click', function () {
            if (!lastOcf226AddDept) {
                showLiveToast('warning', 'Old Center Fee', 'Select a department first.');
                return;
            }
            const btn = $(this);

            cacheOcf226AddPageEdits(lastOcf226AddDept);
            const pending = ocf226AddPendingEdit[lastOcf226AddDept] || {};
            const courses = Object.keys(pending);
            if (courses.length === 0) {
                showLiveToast('info', 'Old Center Fee', 'No unsaved changes to save.');
                return;
            }

            btn.prop('disabled', true).html('<i class="bi bi-hourglass-split me-2"></i>Saving ' + courses.length + ' course(s)...');

            let completed = 0;
            let failed = 0;
            let firstError = '';

            courses.forEach(function (course) {
                const data = pending[course];
                saveOcf226FeeData(lastOcf226AddDept, course, data, null, function (ok, errMsg) {
                    completed++;
                    if (!ok) {
                        failed++;
                        if (!firstError) firstError = errMsg;
                    }
                    if (completed === courses.length) {
                        btn.prop('disabled', false).html('<i class="bi bi-save me-2"></i>Save All');
                        if (failed > 0) {
                            showLiveToast('danger', 'Old Center Fee', 'Saved ' + (courses.length - failed) + ' of ' + courses.length + ' courses. ' + (firstError || 'Some failed.'));
                        } else {
                            showLiveToast('success', 'Old Center Fee', 'Saved ' + courses.length + ' course(s) successfully.');
                        }
                    }
                }, true);
            });
        });

        $(document).on('click', '.nav-academics-22-26-center-fee-add', function () {
            loadOcf226AddDepartments();
            if (lastOcf226AddDept) {
                // Refresh the course list (new courses may have been added elsewhere)
                // while preserving unsaved edits — those are cached live as the user types.
                cacheOcf226AddPageEdits(lastOcf226AddDept);
                ocf226AddCourses = [];
                loadOcf226AddTable(lastOcf226AddDept);
            }
        });

        // ===================================================================
        // OLD ACADEMIC — CENTER FEE (VIEW SECTION)
        // ===================================================================

        let lastOcf226ViewDept = '';
        let ocf226ViewFeesCache = {};   // dept -> { course: feeRow }
        let ocf226ViewCourses = [];     // courses of the current dept (cached for pagination)
        let ocf226ViewPage = 1;         // current page (1-based)

        // Load the department's courses (cached for pagination) and merge in saved fees.
        function loadOcf226ViewTable(dept) {
            if (!dept) {
                $('#ocf226-view-table-wrapper').hide();
                $('#ocf226-view-empty').hide();
                return;
            }

            const fetchOcf226ViewCourses = function (deptName) {
                $.ajax({
                    url: "{{ route('academics-22-26-fetch-courses-by-dept') }}",
                    method: 'POST',
                    data: { _token: '{{ csrf_token() }}', department: deptName },
                    success: function (res) {
                        if (deptName !== lastOcf226ViewDept) return; // stale response
                        ocf226ViewCourses = res.courses || [];
                        renderOcf226ViewPage(deptName);
                    },
                    error: function () {
                        $('#ocf226-view-table-wrapper').hide();
                        $('#ocf226-view-empty').show();
                    }
                });
            };

            const fetchFees = function (feeRes) {
                if (dept !== lastOcf226ViewDept) return;
                const feeMap = {};
                if (feeRes.data) {
                    feeRes.data.forEach(f => { feeMap[f.course] = f; });
                }
                ocf226ViewFeesCache[dept] = feeMap;
                fetchOcf226ViewCourses(dept);
            };

            if (ocf226ViewFeesCache[dept]) {
                fetchOcf226ViewCourses(dept);
            } else {
                $.get("{{ route('academics-22-26-center-fees-fetch') }}", { department: dept }, fetchFees)
                    .fail(function () {
                        $('#ocf226-view-table-wrapper').hide();
                        $('#ocf226-view-empty').show();
                    });
            }
        }

        // Render only the current page (OCF226_PAGE_SIZE rows) of the dept's course
        // table, with continuous serial numbers and a pagination bar.
        function renderOcf226ViewPage(dept) {
            if (dept !== lastOcf226ViewDept) return;
            if (ocf226ViewCourses.length === 0) {
                $('#ocf226-view-table-wrapper').hide();
                $('#ocf226-view-empty').show();
                $('#ocf226-view-pagination').empty();
                return;
            }

            const total = ocf226ViewCourses.length;
            const totalPages = Math.max(1, Math.ceil(total / OCF226_PAGE_SIZE));
            if (ocf226ViewPage > totalPages) ocf226ViewPage = totalPages;
            if (ocf226ViewPage < 1) ocf226ViewPage = 1;

            const start = (ocf226ViewPage - 1) * OCF226_PAGE_SIZE;
            const pageCourses = ocf226ViewCourses.slice(start, start + OCF226_PAGE_SIZE);
            const feeMap = ocf226ViewFeesCache[dept] || {};

            let rows = '';
            pageCourses.forEach(function (c, idx) {
                const index = start + idx + 1; // continuous serial across pages
                const courseName = c.course;
                const f = feeMap[courseName];
                const hasFee = !!f;
                const money = function (v) { return '₹' + (parseFloat(v) || 0).toFixed(2); };
                const actions = hasFee
                    ? `<button class="btn btn-sm btn-primary fze ocf226-view-edit-btn me-1"
                                    data-id="${f.id}"
                                    data-course="${courseName}"
                                    data-old1="${f.old_fee1}"
                                    data-old2="${f.old_fee2}"
                                    data-old3="${f.old_fee3}"
                                    data-new="${f.new_fee}"
                                    data-con="${f.consultant_fee}">
                                    <i class="bi bi-pencil"></i> Edit
                                </button>
                                <button class="btn btn-sm btn-danger fze ocf226-view-delete-btn" data-id="${f.id}" data-course="${courseName}">
                                    <i class="bi bi-trash"></i> Delete
                                </button>`
                    : '<span class="text-muted fze small">Not set</span>';

                rows += `
                            <tr data-id="${f ? f.id : ''}">
                                <td class="fze text-center align-middle">${index}</td>
                                <td class="fze main-font text-capitalize align-middle">${courseName}</td>
                                <td class="fze main-font text-center align-middle">${money(f ? f.old_fee1 : 0)}</td>
                                <td class="fze main-font text-center align-middle">${money(f ? f.old_fee2 : 0)}</td>
                                <td class="fze main-font text-center align-middle">${money(f ? f.old_fee3 : 0)}</td>
                                <td class="fze main-font text-center align-middle">${money(f ? f.new_fee : 0)}</td>
                                <td class="fze main-font text-center align-middle">${money(f ? f.consultant_fee : 0)}</td>
                                <td class="text-center align-middle">${actions}</td>
                            </tr>`;
            });

            $('#ocf226-view-tbody').html(rows);
            $('#ocf226-view-table-wrapper').show();
            $('#ocf226-view-empty').hide();
            renderOcf226Pagination('#ocf226-view-pagination', totalPages, ocf226ViewPage, start, pageCourses.length, total, 'ocf226-view-page-link');
        }

        function loadOcf226ViewDepartments() {
            const prev = $('#ocf226-view-department').val();
            $.get('{{ route("academics-22-26-fetch-departments") }}', function(res) {
                if (res && res.length > 0) {
                    var html = '<option value="">-- Select Department --</option>';
                    $.each(res, function(i, item) {
                        if (item.department) {
                            html += '<option value="' + item.department + '">' + item.department + '</option>';
                        }
                    });
                    $('#ocf226-view-department').html(html).val(prev);
                }
            });
        }

        $('#ocf226-view-department').on('change', function () {
            lastOcf226ViewDept = $(this).val();
            ocf226ViewPage = 1;
            ocf226ViewCourses = [];
            loadOcf226ViewTable(lastOcf226ViewDept);
        });

        // View-section pagination navigation
        $(document).on('click', '.ocf226-view-page-link', function (e) {
            e.preventDefault();
            const p = parseInt($(this).data('page'), 10);
            const totalPages = Math.max(1, Math.ceil(ocf226ViewCourses.length / OCF226_PAGE_SIZE));
            if (isNaN(p) || p < 1 || p > totalPages || p === ocf226ViewPage) return;
            ocf226ViewPage = p;
            renderOcf226ViewPage(lastOcf226ViewDept);
        });

        // Open Edit Modal
        $(document).on('click', '.ocf226-view-edit-btn', function () {
            const btn = $(this);
            $('#ocf226-edit-id').val(btn.data('id'));
            $('#ocf226-edit-course-name').text(btn.data('course'));
            $('#ocf226-edit-old-fee1').val(btn.data('old1'));
            $('#ocf226-edit-old-fee2').val(btn.data('old2'));
            $('#ocf226-edit-old-fee3').val(btn.data('old3'));
            $('#ocf226-edit-new-fee').val(btn.data('new'));
            $('#ocf226-edit-consultant-fee').val(btn.data('con'));
            $('.result-ocf226-edit').html('');
            new bootstrap.Modal(document.getElementById('edit226CenterFeeModal')).show();
        });

        // Save from Edit Modal
        $('#ocf226-edit-save-btn').on('click', function () {
            const btn = $(this);
            const course  = $('#ocf226-edit-course-name').text();
            const dept    = $('#ocf226-view-department').val();
            const old1    = $('#ocf226-edit-old-fee1').val();
            const old2    = $('#ocf226-edit-old-fee2').val();
            const old3    = $('#ocf226-edit-old-fee3').val();
            const newFee  = $('#ocf226-edit-new-fee').val();
            const conFee  = $('#ocf226-edit-consultant-fee').val();

            btn.prop('disabled', true).html('<i class="bi bi-hourglass-split me-2"></i>Saving...');

            $.ajax({
                url: "{{ route('academics-22-26-center-fees-save') }}",
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    department: dept,
                    course: course,
                    old_fee1: old1,
                    old_fee2: old2,
                    old_fee3: old3,
                    new_fee: newFee,
                    consultant_fee: conFee
                },
                success: function () {
                    btn.prop('disabled', false).html('<i class="bi bi-save me-2"></i>Save Changes');
                    $('.result-ocf226-edit').html('<div class="alert alert-success fze">Saved successfully!</div>');
                    setTimeout(() => {
                        $('#edit226CenterFeeModal').modal('hide');
                        delete ocf226ViewFeesCache[dept];
                        loadOcf226ViewTable(dept);
                    }, 800);
                },
                error: function (xhr) {
                    btn.prop('disabled', false).html('<i class="bi bi-save me-2"></i>Save Changes');
                    const msg = xhr.responseJSON?.message || 'Error saving changes.';
                    $('.result-ocf226-edit').html(`<div class="alert alert-danger fze">${msg}</div>`);
                }
            });
        });

        // Delete row
        $(document).on('click', '.ocf226-view-delete-btn', function () {
            const id     = $(this).data('id');
            const course = $(this).data('course');
            const dept   = $('#ocf226-view-department').val();

            if (!confirm(`Delete old center fee for "${course}"? This cannot be undone.`)) return;

            $.ajax({
                url: `/academics-22-26/center-fees/${id}`,
                method: 'DELETE',
                data: { _token: '{{ csrf_token() }}' },
                success: function () {
                    showLiveToast('success', 'Deleted', `Old center fee for "${course}" removed.`);
                    delete ocf226ViewFeesCache[dept];
                    loadOcf226ViewTable(dept);
                },
                error: function () {
                    showLiveToast('danger', 'Error', 'Failed to delete. Please try again.');
                }
            });
        });

        // Reload view table when switching to view section via nav (fresh data)
        $(document).on('click', '.nav-academics-22-26-center-fee-view', function () {
            loadOcf226ViewDepartments();
            if (lastOcf226ViewDept) {
                delete ocf226ViewFeesCache[lastOcf226ViewDept];
                loadOcf226ViewTable(lastOcf226ViewDept);
            }
        });

        // ===================================================================

        // ═══════════════════════════════════════════════════════════════
        // ACADEMICS 22-26 - DEPARTMENT / COURSE / SUBJECT VIEWS
        // ═══════════════════════════════════════════════════════════════
        // ── Old Department / Course / Subject Views ──
        function loadDepartments226(page) {
            page = page || 1;
            var search = $('#dept-226-search').val() || '';
            var visibilityFilter = $('#dept-226-status-filter').val() || '';
            var tbody = $('#departments-226-tbody');
            var empty = $('#departments-226-empty');
            tbody.html('<tr><td colspan="5" class="text-center fze py-3"><div class="spinner-border spinner-border-sm text-primary me-2"></div>Loading...</td></tr>');
            empty.hide();
            $.ajax({
                url: '{{ route("admin-226-departments") }}',
                type: 'GET',
                data: { page: page, per_page: 20, search: search, status: visibilityFilter },
                success: function(res) {
                    tbody.empty();
                    if (res.data && res.data.length > 0) {
                        $.each(res.data, function(i, item) {
                            var statusBadge = item.is_visible == 1
                                ? '<span class="badge bg-success"><i class="bi bi-eye me-1"></i>Visible</span>'
                                : '<span class="badge bg-secondary"><i class="bi bi-eye-slash me-1"></i>Hidden</span>';
                            var description = (item.department_content || '').substring(0, 60);
                            if ((item.department_content || '').length > 60) description += '...';
                            tbody.append(
                                '<tr>' +
                                '<td class="fze main-font text-center">' + (i + 1) + '</td>' +
                                '<td class="fze main-font text-capitalize">' + (item.department || 'N/A') + '</td>' +
                                '<td class="fze main-font">' + description + '</td>' +
                                '<td class="fze main-font text-center">' + statusBadge + '</td>' +
                                '<td class="fze main-font text-center">' +
                                    '<button class="btn btn-info shadow-none border-0 me-1 edit-226-dept-btn" data-bs-toggle="modal" data-bs-target="#edit-226-department-modal" data-id="' + item.id + '" data-name="' + (item.department || '') + '" data-content="' + (item.department_content || '') + '" data-visible="' + (item.is_visible == 1 ? 1 : 0) + '"><i class="fa-solid fa-pen-to-square"></i></button>' +
                                    '<button class="btn btn-danger shadow-none border-0 delete-226-dept-btn" data-id="' + item.id + '"><i class="fa-solid fa-trash"></i></button>' +
                                '</td>' +
                                '</tr>'
                            );
                        });
                        var pagination = '<nav><ul class="pagination pagination-sm">';
                        if (res.prev_page_url) {
                            pagination += '<li class="page-item"><a class="page-link fze" href="javascript:void(0)" onclick="loadDepartments226(' + (res.current_page - 1) + ')">Previous</a></li>';
                        }
                        for (var p = 1; p <= res.last_page; p++) {
                            pagination += '<li class="page-item ' + (p === res.current_page ? 'active' : '') + '"><a class="page-link fze" href="javascript:void(0)" onclick="loadDepartments226(' + p + ')">' + p + '</a></li>';
                        }
                        if (res.next_page_url) {
                            pagination += '<li class="page-item"><a class="page-link fze" href="javascript:void(0)" onclick="loadDepartments226(' + (res.current_page + 1) + ')">Next</a></li>';
                        }
                        pagination += '</ul></nav>';
                        $('#departments-226-pagination').html(pagination);
                    } else {
                        tbody.html('');
                        empty.show();
                        $('#departments-226-pagination').empty();
                    }
                },
                error: function() {
                    tbody.html('<tr><td colspan="5" class="text-center fze text-danger py-4"><i class="bi bi-exclamation-triangle me-2"></i>Failed to load data.</td></tr>');
                }
            });
        }

        $(document).on('click', '.nav-academics-22-26-add-department', function() { loadDepartments226(1); });
        $(document).on('change', '#dept-226-status-filter', function() { loadDepartments226(1); });
        var dept226SearchTimer;
        $(document).on('keyup', '#dept-226-search', function() {
            clearTimeout(dept226SearchTimer);
            dept226SearchTimer = setTimeout(function() { loadDepartments226(1); }, 500);
        });

        // ── Old Department Edit ──
        $(document).on('click', '.edit-226-dept-btn', function() {
            var btn = $(this);
            $('#edit-226-dept-id').val(btn.data('id'));
            $('#edit-226-dept-name').val(btn.data('name'));
            $('#edit-226-dept-content').val(btn.data('content'));
            $('#edit-226-dept-visible').prop('checked', btn.data('visible') == 1);
            $('.edit-226-department-result').empty();
        });

        $(document).on('submit', '#edit-226-department-form', function(e) {
            e.preventDefault();
            var $form = $(this);
            var btn = $form.find('button[type="submit"]');
            btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span>');
            $.ajax({
                url: '{{ route("academics-22-26-update-department") }}',
                method: 'POST',
                data: $form.serialize(),
                success: function(r) {
                    if (r.status === 'success') {
                        $('#edit-226-department-modal').modal('hide');
                        loadDepartments226(1);
                    } else {
                        $form.find('.edit-226-department-result').html('<div class="alert alert-danger fze alert-dismissible fade show"><strong>' + (r.message || 'Something went wrong.') + '</strong><button type="button" class="btn-close shadow-none" data-bs-dismiss="alert"></button></div>');
                    }
                },
                error: function(xhr) {
                    var msg = 'Something went wrong.';
                    if (xhr.responseJSON && xhr.responseJSON.message) msg = xhr.responseJSON.message;
                    $form.find('.edit-226-department-result').html('<div class="alert alert-danger fze alert-dismissible fade show"><strong>' + msg + '</strong><button type="button" class="btn-close shadow-none" data-bs-dismiss="alert"></button></div>');
                },
                complete: function() { btn.prop('disabled', false).html('Save Changes'); }
            });
        });

        // ── Old Department Delete ──
        $(document).on('click', '.delete-226-dept-btn', function() {
            if (!confirm('Delete this department?')) return;
            var id = $(this).data('id');
            var btn = $(this);
            btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span>');
            $.ajax({
                url: '{{ route("academics-22-26-delete-department") }}',
                method: 'POST',
                data: { id: id, _token: '{{ csrf_token() }}' },
                success: function(r) {
                    if (r.status === 'success') {
                        loadDepartments226(1);
                    } else {
                        alert(r.message || 'Failed to delete.');
                    }
                },
                error: function() { alert('Failed to delete department.'); },
                complete: function() { btn.prop('disabled', false).html('<i class="fa-solid fa-trash"></i>'); }
            });
        });

        // ── Old Department Add Form (updated for new fields) ──
        $(document).on('submit', '#academics-22-26-add-department-form', function(e) {
            e.preventDefault();
            var $form = $(this);
            var btn = $form.find('button[type="submit"]');
            btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span>');
            $.ajax({
                url: '{{ route("academics-22-26-add-department") }}',
                method: 'POST',
                data: $form.serialize(),
                success: function(r) {
                    $form.find('.academics-22-26-add-department-result-inner').html('<div class="alert alert-success fze alert-dismissible fade show"><strong>' + r.message + '</strong><button type="button" class="btn-close shadow-none" data-bs-dismiss="alert"></button></div>');
                    $form[0].reset();
                    $form.find('#academics-22-26-department-visibility').prop('checked', true);
                    if (typeof loadDepartments226 === 'function') loadDepartments226(1);
                    if (typeof refresh226DepartmentDropdowns === 'function') refresh226DepartmentDropdowns();
                    setTimeout(function(){ $form.find('.alert').alert('close'); }, 3000);
                },
                error: function(xhr) {
                    var msg = 'Something went wrong.';
                    if (xhr.responseJSON && xhr.responseJSON.message) msg = xhr.responseJSON.message;
                    $form.find('.academics-22-26-add-department-result-inner').html('<div class="alert alert-danger fze alert-dismissible fade show"><strong>' + msg + '</strong><button type="button" class="btn-close shadow-none" data-bs-dismiss="alert"></button></div>');
                },
                complete: function() { btn.prop('disabled', false).html('Submit'); }
            });
        });

        function loadCourseFilters226() {
            // Populate the add course form department dropdown
            $.get('{{ route("academics-22-26-fetch-departments") }}', function(res) {
                if (res && res.length > 0) {
                    var formHtml = '<option value="">-- Select Department --</option>';
                    $.each(res, function(i, item) {
                        if (item.department) {
                            formHtml += '<option value="' + item.department + '">' + item.department + '</option>';
                        }
                    });
                    $('#academics-22-26-course-department').html(formHtml);
                }
            });
        }

        $(document).on('click', '.nav-academics-22-26-add-course', function() {
            loadCourseFilters226();
        });

        // ── Refresh all 22-26 department dropdowns (batch / exam held / occupied / view course) ──
        function rebuildDeptSelectOptions($sel, depts) {
            if (!$sel.length) return;
            var prev = $sel.val();
            var phVal = $sel.find('option').first().val() || '';
            var phText = $sel.find('option').first().text() || '-- Select Department --';
            var html = '<option value="' + phVal + '">' + phText + '</option>';
            $.each(depts, function(i, item) {
                if (item.department) {
                    html += '<option value="' + item.department + '">' + item.department + '</option>';
                }
            });
            $sel.html(html);
            if (prev && $sel.find('option[value="' + prev + '"]').length) $sel.val(prev);
        }

        function refresh226DepartmentDropdowns() {
            $.get('{{ route("academics-22-26-fetch-departments") }}', function(res) {
                if (!res || !res.length) return;
                ['#academics-22-26-batch-dept', '#academics-22-26-eh-dept', '#academics-22-26-occ-dept', '#academics-22-26-occ-dept-filter', '#view-course-226-dept-filter', '#academics-22-26-course-department'].forEach(function(sel) {
                    rebuildDeptSelectOptions($(sel), res);
                });
            });
        }

        function refreshOldDepartmentDropdowns() {
            $.get('{{ route("academics-old-fetch-departments") }}', function(res) {
                if (!res || !res.length) return;
                ['#academics-old-batch-dept', '#academics-old-eh-dept', '#academics-old-occ-dept', '#academics-old-occ-dept-filter', '#old-view-course-dept-filter', '#academics-old-course-department'].forEach(function(sel) {
                    rebuildDeptSelectOptions($(sel), res);
                });
            });
        }


        // ═══════════════════════════════════════════════════════════════

        // ═══════════════════════════════════════════════════════════════
        // ACADEMICS 22-26 - DEPARTMENT, COURSE, BATCH, SESSION, OCCUPIED, EXAM HELD
        // ═══════════════════════════════════════════════════════════════

        // ── Academics 22-26: Add Course ──
        $(document).on('submit', '#academics-22-26-add-course-form', function(e) {
            e.preventDefault();
            var $form = $(this);
            var btn = $form.find('button[type="submit"]');
            btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span>');
            $.ajax({
                url: '{{ route("academics-22-26-add-course") }}',
                method: 'POST',
                data: $form.serialize(),
                success: function(r) {
                    $form.find('.academics-22-26-add-course-result').html('<div class="alert alert-success fze alert-dismissible fade show"><strong>' + r.message + '</strong><button type="button" class="btn-close shadow-none" data-bs-dismiss="alert"></button></div>');
                    $form[0].reset();
                    if (typeof loadAcademics226ViewCourses === 'function') loadAcademics226ViewCourses(1);
                    setTimeout(function(){ $form.find('.alert').alert('close'); }, 3000);
                },
                error: function(xhr) {
                    var msg = 'Something went wrong.';
                    if (xhr.responseJSON && xhr.responseJSON.message) msg = xhr.responseJSON.message;
                    $form.find('.academics-22-26-add-course-result').html('<div class="alert alert-danger fze alert-dismissible fade show"><strong>' + msg + '</strong><button type="button" class="btn-close shadow-none" data-bs-dismiss="alert"></button></div>');
                },
                complete: function() { btn.prop('disabled', false).html('Submit'); }
            });
        });

        // ── Academics 22-26: View Course (load on nav click) ──
        function loadAcademics226ViewCourses(page) {
            page = page || 1;
            var search = $('#view-course-226-search').val() || '';
            var dept = $('#view-course-226-dept-filter').val() || '';
            var tbody = $('#academics-22-26-view-course-tbody');
            var empty = $('#academics-22-26-view-course-empty');
            tbody.html('<tr><td colspan="8" class="text-center fze py-3"><div class="spinner-border spinner-border-sm text-primary me-2"></div>Loading...</td></tr>');
            empty.hide();
            $.ajax({
                url: '{{ route("admin-226-courses") }}',
                type: 'GET',
                data: { page: page, per_page: 20, search: search, department: dept },
                success: function(res) {
                    tbody.empty();
                    if (res.data && res.data.length > 0) {
                        $.each(res.data, function(i, item) {
                            tbody.append(
                                '<tr>' +
                                '<td class="fze main-font text-center">' + item.id + '</td>' +
                                '<td class="fze main-font">' + (item.short_name || 'N/A') + '</td>' +
                                '<td class="fze main-font">' + (item.course || 'N/A') + '</td>' +
                                '<td class="fze main-font text-capitalize">' + (item.department || 'N/A') + '</td>' +
                                '<td class="fze main-font text-center">' + (item.duration || 'N/A') + '</td>' +
                                '<td class="fze main-font text-center">' + (item.eligibility || 'N/A') + '</td>' +
                                '<td class="fze main-font text-center">' + (item.student_fees ? 'Rs. ' + item.student_fees : '—') + '</td>' +
                                '<td class="fze main-font text-center">' +
                                    '<button class="btn btn-info shadow-none border-0 view-226-course-btn" data-bs-toggle="modal" data-bs-target="#view-226-course-modal"' +
                                        ' data-id="' + item.id + '"' +
                                        ' data-short="' + (item.short_name || '') + '"' +
                                        ' data-name="' + (item.course || '') + '"' +
                                        ' data-dept="' + (item.department || '') + '"' +
                                        ' data-duration="' + (item.duration || '') + '"' +
                                        ' data-eligibility="' + (item.eligibility || '') + '"' +
                                        ' data-sfees="' + (item.student_fees || '') + '"' +
                                        ' data-cnfees="' + (item.center_new_student_fees || '') + '"' +
                                        ' data-cofees="' + (item.center_old_student_fees || '') + '"' +
                                        ' data-consfees="' + (item.consultant_fees || '') + '">' +
                                    '<i class="bi bi-eye"></i></button>' +
                                '</td>' +
                                '</tr>'
                            );
                        });
                        var pagination = '<nav><ul class="pagination pagination-sm">';
                        if (res.prev_page_url) {
                            pagination += '<li class="page-item"><a class="page-link fze" href="javascript:void(0)" onclick="loadAcademics226ViewCourses(' + (res.current_page - 1) + ')">Previous</a></li>';
                        }
                        for (var p = 1; p <= res.last_page; p++) {
                            pagination += '<li class="page-item ' + (p === res.current_page ? 'active' : '') + '"><a class="page-link fze" href="javascript:void(0)" onclick="loadAcademics226ViewCourses(' + p + ')">' + p + '</a></li>';
                        }
                        if (res.next_page_url) {
                            pagination += '<li class="page-item"><a class="page-link fze" href="javascript:void(0)" onclick="loadAcademics226ViewCourses(' + (res.current_page + 1) + ')">Next</a></li>';
                        }
                        pagination += '</ul></nav>';
                        $('#academics-22-26-view-course-pagination').html(pagination);
                    } else {
                        tbody.html('');
                        empty.show();
                        $('#academics-22-26-view-course-pagination').empty();
                    }
                },
                error: function() {
                    tbody.html('<tr><td colspan="9" class="text-center fze text-danger py-4"><i class="bi bi-exclamation-triangle me-2"></i>Failed to load data.</td></tr>');
                }
            });
        }

        function loadViewCourseFilters226() {
            $.get('{{ route("academics-22-26-fetch-departments") }}', function(res) {
                if (res && res.length > 0) {
                    var filterHtml = '<option value="">-- All Departments --</option>';
                    $.each(res, function(i, item) {
                        if (item.department) {
                            filterHtml += '<option value="' + item.department + '">' + item.department + '</option>';
                        }
                    });
                    $('#view-course-226-dept-filter').html(filterHtml);
                }
            });
        }

        $(document).on('click', '.nav-academics-22-26-view-course', function() {
            refresh226DepartmentDropdowns();
            loadViewCourseFilters226();
            loadAcademics226ViewCourses(1);
        });
        $(document).on('change', '#view-course-226-dept-filter', function() { loadAcademics226ViewCourses(1); });
        // ── Old Course View (read-only modal) ──
        $(document).on('click', '.view-226-course-btn', function() {
            var btn = $(this);
            $('#view-course-226-id').text(btn.data('id'));
            $('#view-course-226-short').text(btn.data('short') || 'N/A');
            $('#view-course-226-name').text(btn.data('name') || 'N/A');
            $('#view-course-226-dept').text(btn.data('dept') || 'N/A');
            $('#view-course-226-duration').text(btn.data('duration') || 'N/A');
            $('#view-course-226-eligibility').text(btn.data('eligibility') || 'N/A');
            $('#view-course-226-sfees').text(btn.data('sfees') ? 'Rs. ' + btn.data('sfees') : 'N/A');
            $('#view-course-226-cnfees').text(btn.data('cnfees') ? 'Rs. ' + btn.data('cnfees') : 'N/A');
            $('#view-course-226-cofees').text(btn.data('cofees') ? 'Rs. ' + btn.data('cofees') : 'N/A');
            $('#view-course-226-consfees').text(btn.data('consfees') ? 'Rs. ' + btn.data('consfees') : 'N/A');
        });

        var viewCourse226SearchTimer;
        $(document).on('keyup', '#view-course-226-search', function() {
            clearTimeout(viewCourse226SearchTimer);
            viewCourse226SearchTimer = setTimeout(function() { loadAcademics226ViewCourses(1); }, 500);
        });



        // ── Academics 22-26: Session ──
        function loadAcademics226Sessions() {
            var tbody = $('#academics-22-26-session-tbody');
            var empty = $('#academics-22-26-session-empty');
            tbody.html('<tr><td colspan="7" class="text-center fze py-3"><div class="spinner-border spinner-border-sm text-primary me-2"></div>Loading...</td></tr>');
            empty.hide();
            $.ajax({
                url: '{{ route("academics-22-26-fetch-sessions") }}',
                type: 'GET',
                success: function(res) {
                    tbody.empty();
                    // Enable "Disable All Current Sessions" only when some session is current
                    var hasCurrent = false;
                    if (res.data) {
                        $.each(res.data, function(i, item) {
                            if (item.is_current) hasCurrent = true;
                        });
                    }
                    $('#clear-226-current-sessions-btn').prop('disabled', !hasCurrent);
                    if (res.data && res.data.length > 0) {
                        $.each(res.data, function(i, item) {
                            var statusBadge = item.status == 'active' ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Inactive</span>';
                            var currentBadge = item.is_current
                                ? '<span class="badge text-white fze px-2 py-1" style="background-color:#7a0202;"><i class="bi bi-check-circle-fill me-1"></i>Current</span>'
                                : '<button class="btn btn-sm btn-outline-secondary fze set-226-current-session-btn" data-id="' + item.id + '" data-name="' + (item.session_name || '') + '" data-status="' + (item.status || '') + '"><i class="bi bi-toggle-off me-1"></i>Set Current</button>';
                            tbody.append(
                                '<tr>' +
                                '<td class="fze main-font text-center">' + (i + 1) + '</td>' +
                                '<td class="fze main-font">' + (item.session_name || 'N/A') + '</td>' +
                                '<td class="fze main-font text-center">' + (formatDateForDisplay(item.start_date) || 'N/A') + '</td>' +
                                '<td class="fze main-font text-center">' + (formatDateForDisplay(item.end_date) || 'N/A') + '</td>' +
                                '<td class="fze main-font text-center">' + statusBadge + '</td>' +
                                '<td class="fze main-font text-center">' + currentBadge + '</td>' +
                                '<td class="fze main-font text-center">' +
                                    '<button class="btn btn-sm btn-outline-primary fze me-1 edit-226-session-btn" type="button"' +
                                        ' data-id="' + item.id + '"' +
                                        ' data-name="' + (item.session_name || '') + '"' +
                                        ' data-start="' + (item.start_date || '') + '"' +
                                        ' data-end="' + (item.end_date || '') + '"' +
                                        ' data-status="' + (item.status || '') + '">' +
                                    '<i class="bi bi-pencil-square me-1"></i>Edit</button>' +
                                    '<div class="form-check form-switch d-inline-block m-0">' +
                                        '<input class="form-check-input toggle-226-session-status" type="checkbox" role="switch" data-id="' + item.id + '" data-is-current="' + (item.is_current ? 'true' : 'false') + '" ' + (item.status === 'active' ? 'checked' : '') + '>' +
                                    '</div>' +
                                '</td>' +
                                '</tr>'
                            );
                        });
                    } else {
                        tbody.html('');
                        empty.show();
                    }
                },
                error: function() {
                    tbody.html('<tr><td colspan="7" class="text-center fze text-danger py-4"><i class="bi bi-exclamation-triangle me-2"></i>Failed to load data.</td></tr>');
                }
            });
        }

        $(document).on('click', '.nav-academics-22-26-session', function() { loadAcademics226Sessions(); });

        // Add Session
        $(document).on('submit', '#academics-22-26-add-session-form', function(e) {
            e.preventDefault();
            var $form = $(this);
            var btn = $form.find('button[type="submit"]');
            var startDate = convertDateToIso($form.find('[name="start_date"]').val());
            var endDate = convertDateToIso($form.find('[name="end_date"]').val());
            var formData = $form.serializeArray().map(function(field) {
                if (field.name === 'start_date') field.value = startDate;
                if (field.name === 'end_date') field.value = endDate;
                return field;
            });
            btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span>');
            $.ajax({
                url: '{{ route("academics-22-26-add-session") }}',
                method: 'POST',
                data: $.param(formData),
                success: function(r) {
                    $form.find('.academics-22-26-add-session-result').html('<div class="alert alert-success fze alert-dismissible fade show"><strong>' + r.message + '</strong><button type="button" class="btn-close shadow-none" data-bs-dismiss="alert"></button></div>');
                    $form[0].reset();
                    loadAcademics226Sessions();
                    setTimeout(function(){ $form.find('.alert').alert('close'); }, 3000);
                },
                error: function(xhr) {
                    var msg = 'Something went wrong.';
                    if (xhr.responseJSON && xhr.responseJSON.message) msg = xhr.responseJSON.message;
                    $form.find('.academics-22-26-add-session-result').html('<div class="alert alert-danger fze alert-dismissible fade show"><strong>' + msg + '</strong><button type="button" class="btn-close shadow-none" data-bs-dismiss="alert"></button></div>');
                },
                complete: function() { btn.prop('disabled', false).html('<i class="bi bi-plus-circle me-1"></i>Add Session'); }
            });
        });

        // Toggle Session Status (Bootstrap switch)
        $(document).on('change', '.toggle-226-session-status', function() {
            var toggle = $(this);
            var id = toggle.data('id');
            var isCurrentSession = toggle.data('is-current') === true || toggle.data('is-current') === 'true';

            if (!toggle.prop('checked') && isCurrentSession) {
                toggle.prop('checked', true);
                if (typeof showLiveToast === 'function') {
                    showLiveToast('danger', 'Action Required', 'Please set another session as current before deactivating this one.');
                } else {
                    alert('Please set another session as current before deactivating this one.');
                }
                return;
            }

            $.ajax({
                url: '{{ route("academics-22-26-toggle-session-status", ["id" => "__ID__"]) }}'.replace('__ID__', id),
                method: 'PATCH',
                data: { _token: '{{ csrf_token() }}' },
                success: function(r) {
                    loadAcademics226Sessions();
                },
                error: function(xhr) {
                    toggle.prop('checked', !toggle.prop('checked'));
                    var msg = 'Unable to update session status.';
                    if (xhr.responseJSON && xhr.responseJSON.message) msg = xhr.responseJSON.message;
                    if (typeof showLiveToast === 'function') {
                        showLiveToast('danger', 'Error', msg);
                    } else {
                        alert(msg);
                    }
                }
            });
        });

        // Edit Session - open modal
        $(document).on('click', '.edit-226-session-btn', function() {
            var btn = $(this);
            $('#edit-session-226-id').val(btn.data('id'));
            $('#edit-session-226-name').val(btn.data('name'));
            $('#edit-session-226-start').val(formatDateForDisplay(btn.data('start')));
            $('#edit-session-226-end').val(formatDateForDisplay(btn.data('end')));
            $('#edit-session-226-status').val(btn.data('status'));
            $('.edit-session-226-result').empty();
            $('#edit-session-226-modal').modal('show');
        });

        // Edit Session - submit
        $(document).on('submit', '#edit-session-226-form', function(e) {
            e.preventDefault();
            var $form = $(this);
            var btn = $form.find('button[type="submit"]');
            var startDate = convertDateToIso($form.find('[name="start_date"]').val());
            var endDate = convertDateToIso($form.find('[name="end_date"]').val());
            var formData = $form.serializeArray().map(function(field) {
                if (field.name === 'start_date') field.value = startDate;
                if (field.name === 'end_date') field.value = endDate;
                return field;
            });
            btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span>');
            $.ajax({
                url: '{{ route("academics-22-26-update-session", ["id" => "__ID__"]) }}'.replace('__ID__', $('#edit-session-226-id').val()),
                method: 'POST',
                data: $.param(formData) + '&_method=PATCH',
                success: function(r) {
                    if (r.status === 'success') {
                        $('#edit-session-226-modal').modal('hide');
                        loadAcademics226Sessions();
                    } else {
                        $form.find('.edit-session-226-result').html('<div class="alert alert-danger fze">' + (r.message || 'Something went wrong.') + '</div>');
                    }
                },
                error: function(xhr) {
                    var msg = 'Something went wrong.';
                    if (xhr.responseJSON && xhr.responseJSON.message) msg = xhr.responseJSON.message;
                    $form.find('.edit-session-226-result').html('<div class="alert alert-danger fze">' + msg + '</div>');
                },
                complete: function() { btn.prop('disabled', false).html('<i class="bi bi-save me-1"></i>Update'); }
            });
        });

        // Set Current Session
        $(document).on('click', '.set-226-current-session-btn', function() {
            var btn = $(this);
            var id = btn.data('id');
            var status = btn.data('status');

            if (status === 'inactive') {
                if (typeof showLiveToast === 'function') {
                    showLiveToast('danger', 'Invalid Session', 'Inactive sessions cannot be set as current.');
                } else {
                    alert('Inactive sessions cannot be set as current.');
                }
                return;
            }

            btn.prop('disabled', true).html('<i class="bi bi-hourglass-split"></i>');
            $.ajax({
                url: '{{ route("academics-22-26-set-current-session", ["id" => "__ID__"]) }}'.replace('__ID__', id),
                method: 'PATCH',
                data: { _token: '{{ csrf_token() }}' },
                success: function(r) {
                    loadAcademics226Sessions();
                    if (r.status === 'success' && typeof showLiveToast === 'function') {
                        showLiveToast('success', 'Current Session', r.message);
                    }
                },
                error: function(xhr) {
                    btn.prop('disabled', false).html('<i class="bi bi-toggle-off me-1"></i>Set Current');
                    var msg = 'Could not update current session.';
                    if (xhr.responseJSON && xhr.responseJSON.message) msg = xhr.responseJSON.message;
                    if (typeof showLiveToast === 'function') {
                        showLiveToast('danger', 'Error', msg);
                    } else {
                        alert(msg);
                    }
                }
            });
        });

        // Disable ALL current sessions (22-26) — no session marked current → old fee applies
        $(document).on('click', '#clear-226-current-sessions-btn', function() {
            var btn = $(this);
            if (!confirm('Disable ALL current sessions? 22-26 admissions will then use the allotted old fee for every session.')) {
                return;
            }
            btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>Disabling...');
            $.ajax({
                url: '{{ route("academics-22-26-clear-current-session") }}',
                method: 'PATCH',
                data: { _token: '{{ csrf_token() }}' },
                success: function(r) {
                    loadAcademics226Sessions();
                    if (typeof showLiveToast === 'function') {
                        showLiveToast('success', 'Current Sessions', r.message || 'Current sessions updated.');
                    }
                },
                error: function(xhr) {
                    var msg = 'Could not disable current sessions.';
                    if (xhr.responseJSON && xhr.responseJSON.message) msg = xhr.responseJSON.message;
                    if (typeof showLiveToast === 'function') {
                        showLiveToast('danger', 'Error', msg);
                    } else {
                        alert(msg);
                    }
                },
                complete: function() {
                    btn.prop('disabled', false).html('<i class="bi bi-toggle-off me-1"></i>Disable All Current Sessions');
                }
            });
        });

        // ── Academics 22-26: Occupied ──

        // ── Academics 22-26: Batch Schedule ──
        // Load courses by department for batch schedule
        // ── Old Batch: Department → Course (with duration for batch type auto-calculation) ──
        $(document).on('change', '#academics-22-26-batch-dept', function() {
            var dept = $(this).val();
            $('#academics-22-26-batch-course').html('<option value="">-- Select Department First --</option>');
            $('#academics-22-26-batch-type').val('');
            $('#academics-22-26-batch-months-selector').html('<p class="fze main-font text-muted mb-0">Select department, course, and session first</p>');
            $('#academics-22-26-batch-months-for-form').val('[]');
            if (!dept) return;
            var courseSelect = $('#academics-22-26-batch-course');
            courseSelect.html('<option value="">Loading...</option>');
            $.ajax({
                url: '{{ route("academics-22-26-fetch-courses-by-dept") }}',
                method: 'POST',
                data: { _token: '{{ csrf_token() }}', department: dept },
                success: function(res) {
                    var html = '<option value="">-- Select Course --</option>';
                    if (res.courses && res.courses.length > 0) {
                        $.each(res.courses, function(i, c) {
                            html += '<option value="' + (c.course || c.short_name) + '" data-duration="' + (c.duration || '') + '">' + (c.course || c.short_name || 'N/A') + '</option>';
                        });
                    } else {
                        html = '<option value="">-- No Courses Found --</option>';
                    }
                    courseSelect.html(html);
                },
                error: function() {
                    courseSelect.html('<option value="">-- Error Loading --</option>');
                }
            });
        });

        // ── Old Batch: Course change → reset session options ──
        // ── Old Batch: Course change → load sessions dynamically ──
        $(document).on('change', '#academics-22-26-batch-course', function() {
            refreshBatch226SessionOptions();
        });
        $(document).on('focus', '#academics-22-26-batch-session', function() {
            refreshBatch226SessionOptions();
        });
        $(document).on('change', '#academics-22-26-batch-session', function() {
            updateAcademics226BatchMonths();
        });

        function refreshBatch226SessionOptions() {
            var course = $('#academics-22-26-batch-course').val();
            if (!course) {
                $('#academics-22-26-batch-session').html('<option value="">Choose Session</option>');
                return;
            }
            $('#academics-22-26-batch-session').html('<option value="">Loading sessions...</option>');
            $.get('{{ route("academics-22-26-fetch-sessions-for-batch") }}', { course: course }, function(data) {
                if (!Array.isArray(data)) {
                    $('#academics-22-26-batch-session').html('<option value="">No sessions available</option>');
                    return;
                }
                var opts = '<option value="">Choose Session</option>';
                $.each(data, function(i, s) {
                    opts += '<option value="' + s.session_name + '">' + s.session_name + '</option>';
                });
                if (opts === '<option value="">Choose Session</option>') {
                    opts = '<option value="">All sessions added for this course</option>';
                }
                $('#academics-22-26-batch-session').html(opts);
            }).fail(function() {
                $('#academics-22-26-batch-session').html('<option value="">Unable to load sessions</option>');
            });
        }

        // ── Old Batch: Auto-calculate batch months and type from course duration ──
        function updateAcademics226BatchMonths() {
            var course = $('#academics-22-26-batch-course').val();
            var session = $('#academics-22-26-batch-session').val();
            if (!course || !session) {
                $('#academics-22-26-batch-type').val('');
                $('#academics-22-26-batch-months-selector').html('<p class="fze main-font text-muted mb-0">Select course and session first</p>');
                $('#academics-22-26-batch-months-for-form').val('[]');
                return;
            }
            var duration = $('#academics-22-26-batch-course option:selected').data('duration') || '';
            var batchMonths = typeof calculateBatchMonths === 'function' ? calculateBatchMonths(duration) : [];
            var batchType = typeof getBatchType === 'function' ? getBatchType(duration) : '-';
            $('#academics-22-26-batch-type').val(batchType);
            renderBatch226MonthsCheckboxes(batchMonths);
        }

        function renderBatch226MonthsCheckboxes(months) {
            if (!months || months.length === 0) {
                $('#academics-22-26-batch-months-selector').html('<p class="fze main-font text-muted mb-0">No batch months available</p>');
                return;
            }
            var html = '';
            $.each(months, function(i, month) {
                html += '<div class="form-check form-check-inline">';
                html += '<input class="form-check-input 226-batch-month-cb" type="checkbox" id="226-batch-month-' + month + '" value="' + month + '" checked>';
                html += '<label class="form-check-label fze main-font" for="226-batch-month-' + month + '">' + month + '</label>';
                html += '</div>';
            });
            $('#academics-22-26-batch-months-selector').html(html);
            updateBatch226MonthsHidden();
            $(document).on('change', '.226-batch-month-cb', function() {
                updateBatch226MonthsHidden();
            });
        }

        function updateBatch226MonthsHidden() {
            var selected = [];
            $('.226-batch-month-cb:checked').each(function() {
                selected.push($(this).val());
            });
            $('#academics-22-26-batch-months-for-form').val(JSON.stringify(selected));
        }

        // ── Old Batch: Load table ──
        function loadAcademics226BatchSchedules() {
            var tbody = $('#academics-22-26-batch-tbody');
            var empty = $('#academics-22-26-batch-empty');
            tbody.html('<tr><td colspan="8" class="text-center fze py-3"><div class="spinner-border spinner-border-sm text-primary me-2"></div>Loading...</td></tr>');
            empty.hide();
            $.ajax({
                url: '{{ route("academics-22-26-fetch-batches") }}',
                type: 'GET',
                success: function(res) {
                    tbody.empty();
                    if (res.success && res.data && Object.keys(res.data).length > 0) {
                        var idx = 1;
                        $.each(res.data, function(key, item) {
                            var statusActive = item.status === 'active';
                            var statusBadge = statusActive ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Inactive</span>';
                            var firstRec = (item.records && item.records.length > 0) ? item.records[0] : {};
                            var toggleBtn = '<button class="btn btn-sm ' + (statusActive ? 'btn-success' : 'btn-danger') + ' shadow-none fze batch-226-toggle-status me-1" data-course="' + item.course + '" data-session="' + item.session + '" title="Click to toggle status"><i class="bi bi-toggle-on"></i></button>';
                            var editBtn = '<button class="btn btn-sm btn-outline-primary shadow-none fze academics-22-26-batch-edit-btn me-1" data-id="' + (firstRec.id || '') + '" data-dept="' + (item.department || '') + '" data-course="' + item.course + '" data-session="' + item.session + '" data-month="' + (firstRec.month || '') + '" data-status="' + (statusActive ? 'active' : 'inactive') + '"><i class="bi bi-pencil"></i></button>';
                            var deleteBtn = '<button class="btn btn-sm btn-outline-danger shadow-none fze academics-22-26-batch-delete-btn" data-course="' + item.course + '" data-session="' + item.session + '" title="Delete"><i class="bi bi-trash"></i></button>';
                            tbody.append(
                                '<tr>' +
                                '<td class="fze main-font text-center">' + (idx++) + '</td>' +
                                '<td class="fze main-font text-capitalize">' + (item.department || 'N/A') + '</td>' +
                                '<td class="fze main-font">' + (item.course || 'N/A') + '</td>' +
                                '<td class="fze main-font">' + (item.session || 'N/A') + '</td>' +
                                '<td class="fze main-font text-center">' + (item.batch_type || '-') + '</td>' +
                                '<td class="fze main-font">' + (item.batch_months || 'N/A') + '</td>' +
                                '<td class="fze main-font text-center">' + statusBadge + '</td>' +
                                '<td class="fze main-font text-center">' + toggleBtn + editBtn + deleteBtn + '</td>' +
                                '</tr>'
                            );
                        });
                    } else {
                        tbody.html('');
                        empty.show();
                    }
                },
                error: function() {
                    tbody.html('<tr><td colspan="8" class="text-center fze text-danger py-4"><i class="bi bi-exclamation-triangle me-2"></i>Failed to load data.</td></tr>');
                }
            });
        }

        $(document).on('click', '.nav-academics-22-26-timetable', function() { refresh226DepartmentDropdowns(); loadAcademics226BatchSchedules(); });

        // ── Old Batch: Add Batch Form Submit (like academic batch) ──
        $(document).on('submit', '#academics-22-26-add-batch-form', function(e) {
            e.preventDefault();
            var $form = $(this);
            var formData = {
                'department': $('#academics-22-26-batch-dept').val(),
                'course': $('#academics-22-26-batch-course').val(),
                'session': $('#academics-22-26-batch-session').val(),
                'batch-months-for-form': $('#academics-22-26-batch-months-for-form').val(),
                '_token': '{{ csrf_token() }}'
            };
            if (!formData['course'] || !formData['session']) {
                $form.find('.academics-22-26-add-batch-result').html('<div class="alert alert-danger fze">Please select department, course, and session</div>');
                return;
            }
            var btn = $form.find('button[type="submit"]');
            btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span>');
            $.ajax({
                url: '{{ route("academics-22-26-add-batch") }}',
                method: 'POST',
                data: formData,
                success: function(r) {
                    $form.find('.academics-22-26-add-batch-result').html('<div class="alert alert-success fze alert-dismissible fade show"><strong>' + r.message + '</strong><button type="button" class="btn-close shadow-none" data-bs-dismiss="alert"></button></div>');
                    $form[0].reset();
                    $('#academics-22-26-batch-months-selector').html('<p class="fze main-font text-muted mb-0">Select department, course, and session first</p>');
                    $('#academics-22-26-batch-type').val('');
                    $('#academics-22-26-batch-months-for-form').val('[]');
                    loadAcademics226BatchSchedules();
                    setTimeout(function(){ $form.find('.alert').alert('close'); }, 3000);
                },
                error: function(xhr) {
                    var msg = 'Something went wrong.';
                    if (xhr.responseJSON && xhr.responseJSON.message) msg = xhr.responseJSON.message;
                    $form.find('.academics-22-26-add-batch-result').html('<div class="alert alert-danger fze alert-dismissible fade show"><strong>' + msg + '</strong><button type="button" class="btn-close shadow-none" data-bs-dismiss="alert"></button></div>');
                },
                complete: function() { btn.prop('disabled', false).html('<i class="bi bi-plus-circle me-1"></i>Add Batch'); }
            });
        });

        // ── Old Batch: Toggle Status (by course+session, like academic batch) ──
        $(document).on('click', '.batch-226-toggle-status', function() {
            var course = $(this).data('course');
            var session = $(this).data('session');
            var btn = $(this);
            btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span>');
            $.ajax({
                url: '{{ route("academics-22-26-toggle-batch-status") }}',
                method: 'PATCH',
                data: { _token: '{{ csrf_token() }}', course: course, session: session },
                success: function(res) {
                    if (res.status === 'success') {
                        loadAcademics226BatchSchedules();
                    }
                },
                error: function(xhr) {
                    btn.prop('disabled', false).html('<i class="bi bi-toggle-on"></i>');
                    var msg = 'Error toggling status';
                    if (xhr.responseJSON && xhr.responseJSON.message) msg = xhr.responseJSON.message;
                    alert(msg);
                }
            });
        });

        // ── Academics 22-26: Exam Held ──
        // Load courses by department for exam held
        // ── 22-26 Exam Held: Cascade Logic (matches academic 22-26 exam held) ──
        function eh226ResetFrom(step) {
            $('#academics-22-26-eh-filter-msg').html('');
            if (step <= 1) $('#academics-22-26-eh-course').html('<option value="">Choose Course</option>');
            if (step <= 2) $('#academics-22-26-eh-year-sem').html('<option value="">Choose Year / Sem</option>').prop('disabled', true);
            if (step <= 3) { $('#academics-22-26-eh-batch').html('<option value="">Choose Batch</option>'); }
        }

        $(document).on('change', '#academics-22-26-eh-dept', function() {
            var dept = $(this).val();
            eh226ResetFrom(1);
            if (!dept) return;
            $.ajax({
                url: '{{ route("academics-22-26-fetch-courses-by-dept") }}',
                method: 'POST',
                data: { _token: '{{ csrf_token() }}', department: dept },
                success: function(res) {
                    if (res.courses && res.courses.length > 0) {
                        $.each(res.courses, function(i, c) {
                            $('#academics-22-26-eh-course').append('<option value="' + (c.course || c.short_name) + '">' + (c.course || c.short_name) + '</option>');
                        });
                    } else {
                        $('#academics-22-26-eh-filter-msg').html('<div class="alert alert-info fze py-2 mb-0"><i class="bi bi-info-circle me-2"></i>No courses found for this department.</div>');
                    }
                },
                error: function() { $('#academics-22-26-eh-filter-msg').html('<div class="alert alert-danger fze py-2 mb-0"><i class="bi bi-exclamation-circle me-2"></i>Failed to load courses.</div>'); }
            });
        });

        $(document).on('change', '#academics-22-26-eh-course', function() {
            var dept = $('#academics-22-26-eh-dept').val(), course = $(this).val();
            eh226ResetFrom(2);
            if (!dept || !course) return;
            $.ajax({
                url: '{{ route("academics-22-26-exam-held-year-sems") }}',
                method: 'POST',
                data: { _token: '{{ csrf_token() }}', department: dept, course: course },
                success: function(res) {
                    if (res.status === 200 && res.options && res.options.length > 0) {
                        $('#academics-22-26-eh-year-sem').prop('disabled', false);
                        $.each(res.options, function(_, opt) {
                            $('#academics-22-26-eh-year-sem').append('<option value="' + opt.label + '" data-year="' + (opt.year || '') + '" data-sem="' + (opt.semester || '') + '">' + opt.label + '</option>');
                        });
                    } else {
                        $('#academics-22-26-eh-filter-msg').html('<div class="alert alert-warning fze py-2 mb-0"><i class="bi bi-exclamation-triangle me-2"></i>No syllabus found for this course. Please add subjects first.</div>');
                    }
                },
                error: function() { $('#academics-22-26-eh-filter-msg').html('<div class="alert alert-danger fze py-2 mb-0"><i class="bi bi-exclamation-circle me-2"></i>Failed to load year/semester options.</div>'); }
            });
        });

        $(document).on('change', '#academics-22-26-eh-year-sem, #academics-22-26-eh-session', function() {
            var course = $('#academics-22-26-eh-course').val(), session = $('#academics-22-26-eh-session').val(), yearSem = $('#academics-22-26-eh-year-sem').val();
            eh226ResetFrom(3);
            if (!course || !session || !yearSem) return;
            $.ajax({
                url: '{{ route("academics-22-26-get-batch-months") }}',
                method: 'GET',
                data: { course: course, session: session },
                success: function(res) {
                    if (res.success && res.batches && res.batches.length > 0) {
                        // Hide months that already have an exam held record for this course+session
                        // (compare trimmed + case-insensitive so formatting drift doesn't leak an added month)
                        var recorded = (res.exam_held_months || []).map(function(m) { return String(m).trim().toLowerCase(); });
                        var available = 0;
                        var opts = '<option value="">Choose Batch</option>';
                        $.each(res.batches, function(_, b) {
                            if (recorded.indexOf(String(b).trim().toLowerCase()) === -1) {
                                opts += '<option value="' + b + '">' + b + '</option>';
                                available++;
                            }
                        });
                        if (available === 0) {
                            $('#academics-22-26-eh-batch').html('<option value="">Choose Batch</option>');
                            $('#academics-22-26-eh-filter-msg').html('<div class="alert alert-success fze py-2 mb-0"><i class="bi bi-check-circle me-2"></i>All months added for this course &amp; session.</div>');
                        } else {
                            $('#academics-22-26-eh-batch').html(opts);
                        }
                    } else {
                        $('#academics-22-26-eh-filter-msg').html('<div class="alert alert-info fze py-2 mb-0"><i class="bi bi-info-circle me-2"></i>No batches found. Please configure batches first.</div>');
                    }
                },
                error: function() { $('#academics-22-26-eh-filter-msg').html('<div class="alert alert-danger fze py-2 mb-0"><i class="bi bi-exclamation-circle me-2"></i>Failed to load batches.</div>'); }
            });
        });

        // ── Old Exam Held: Load All Records ──
        function loadAcademics226ExamHeld() {
            $.get('{{ route("academics-22-26-fetch-exam-held") }}', function(res) {
                if (res.data && res.data.length > 0) {
                    render226ExamHeldRows(res.data);
                } else {
                    $('#academics-22-26-eh-saved-tbody').html('<tr><td colspan="10" class="text-center fze text-muted py-3">No saved records.</td></tr>');
                }
            }).fail(function() {
                $('#academics-22-26-eh-saved-tbody').html('<tr><td colspan="10" class="text-center fze text-danger py-3">Failed to load records.</td></tr>');
            });
        }

        function render226ExamHeldRows(records) {
            var termNorm = { 'first year': '1st Year', '1st year': '1st Year', '1 year': '1st Year', '1st': '1st Year', '1': '1st Year', 'second year': '2nd Year', '2nd year': '2nd Year', '2 year': '2nd Year', '2nd': '2nd Year', '2': '2nd Year', 'third year': '3rd Year', '3rd year': '3rd Year', '3 year': '3rd Year', '3rd': '3rd Year', '3': '3rd Year' };
            var normTerm = function(t) { var s = String(t || '').trim(); return termNorm[s.toLowerCase()] || s; };
            var rows = '';
            $.each(records, function(i, row) {
                var yearSem = '';
                if (row.year || row.semester) {
                    yearSem = (normTerm(row.year) || '') + (row.semester ? ' - Sem ' + normTerm(row.semester) : '');
                } else {
                    yearSem = 'Final';
                }
                var pubDate = row.date_of_publication ? (row.date_of_publication.split('T')[0] || row.date_of_publication) : '';
                var issueDate = row.date_of_issue ? (row.date_of_issue.split('T')[0] || row.date_of_issue) : '';
                if (pubDate && pubDate.match(/^\d{4}-\d{2}-\d{2}$/)) {
                    var parts = pubDate.split('-');
                    var months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
                    pubDate = parts[2] + ' ' + months[parseInt(parts[1])-1] + ' ' + parts[0];
                }
                if (issueDate && issueDate.match(/^\d{4}-\d{2}-\d{2}$/)) {
                    var parts = issueDate.split('-');
                    var months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
                    issueDate = parts[2] + ' ' + months[parseInt(parts[1])-1] + ' ' + parts[0];
                }
                rows += '<tr>' +
                    '<td class="fze main-font text-center">' + (i+1) + '</td>' +
                    '<td class="fze main-font">' + (row.department || '') + '</td>' +
                    '<td class="fze main-font">' + (row.course || '') + '</td>' +
                    '<td class="fze main-font">' + yearSem + '</td>' +
                    '<td class="fze main-font">' + (row.session || '') + '</td>' +
                    '<td class="fze main-font">' + (row.batch || '\u2014') + '</td>' +
                    '<td class="fze main-font text-center">' + (row.exam_held || '') + '</td>' +
                    '<td class="fze main-font text-center">' + pubDate + '</td>' +
                    '<td class="fze main-font text-center">' + issueDate + '</td>' +
                    '<td class="text-center" style="white-space:nowrap;">' +
                        '<button class="btn btn-sm btn-primary shadow-none fze me-1 academics-22-26-exam-edit-btn" data-id="' + row.id + '" data-exam-held="' + (row.exam_held || '') + '" data-pub="' + (row.date_of_publication || '') + '" data-issue="' + (row.date_of_issue || '') + '" title="Edit"><i class="bi bi-pencil"></i></button>' +
                        '<button class="btn btn-sm btn-danger shadow-none fze academics-22-26-exam-delete-btn" data-id="' + row.id + '" title="Delete"><i class="bi bi-trash"></i></button>' +
                    '</td></tr>';
            });
            $('#academics-22-26-eh-saved-tbody').html(rows);
        }

        $(document).on('click', '.nav-academics-22-26-exam-held', function() { refresh226DepartmentDropdowns(); loadAcademics226ExamHeld(); });

        // ── Old Exam Held: Save ──
        $(document).on('click', '#academics-22-26-eh-save-btn', function() {
            var dept = $('#academics-22-26-eh-dept').val(), course = $('#academics-22-26-eh-course').val(),
                yearSem = $('#academics-22-26-eh-year-sem').val(), session = $('#academics-22-26-eh-session').val(),
                batch = $('#academics-22-26-eh-batch').val(), examHeld = $('#academics-22-26-eh-exam-held').val(),
                pubDate = $('#academics-22-26-eh-date-publication').val(), issueDate = $('#academics-22-26-eh-date-issue').val();
            var sel = $('#academics-22-26-eh-year-sem option:selected');
            var year = sel.data('year') || '', semester = sel.data('sem') || '';

            if (!dept || !course || !yearSem || !session || !batch || !examHeld || !pubDate || !issueDate) {
                $('#academics-22-26-eh-save-msg').html('<div class="alert alert-warning fze py-2 mb-0"><i class="bi bi-exclamation-triangle me-2"></i>Please fill all required fields.</div>');
                return;
            }

            var btn = $(this);
            btn.prop('disabled', true).html('<i class="bi bi-hourglass-split me-1"></i>Saving...');
            $('#academics-22-26-eh-save-msg').html('');
            $.ajax({
                url: '{{ route("academics-22-26-add-exam-held") }}',
                method: 'POST',
                contentType: 'application/json',
                data: JSON.stringify({ _token: '{{ csrf_token() }}', department: dept, course: course,
                    year: year, semester: semester, session: session, batch: batch,
                    exam_held: examHeld,
                    date_of_publication: pubDate,
                    date_of_issue: issueDate }),
                success: function(r) {
                    btn.prop('disabled', false).html('<i class="bi bi-save me-1"></i>Save Exam Held');
                    if (r.status === 'success') {
                        $('#academics-22-26-eh-save-msg').html('<div class="alert alert-success fze py-2 mb-0"><i class="bi bi-check-circle me-2"></i>' + (r.message || 'Saved successfully!') + '</div>');
                        setTimeout(function() { $('#academics-22-26-eh-save-msg').html(''); }, 3000);
                        loadAcademics226ExamHeld();
                        // Reset the whole form after a successful save
                        eh226ResetFrom(1);
                        $('#academics-22-26-eh-dept').val('');
                        $('#academics-22-26-eh-session').val('');
                        $('#academics-22-26-eh-exam-held').val('');
                        $('#academics-22-26-eh-date-publication').val('');
                        $('#academics-22-26-eh-date-issue').val('');
                    }
                },
                error: function(xhr) {
                    btn.prop('disabled', false).html('<i class="bi bi-save me-1"></i>Save Exam Held');
                    var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Save failed.';
                    $('#academics-22-26-eh-save-msg').html('<div class="alert alert-danger fze py-2 mb-0"><i class="bi bi-exclamation-circle me-2"></i>' + msg + '</div>');
                }
            });
        });

        // ── Old Exam Held: Edit ──
        $(document).on('click', '.academics-22-26-exam-edit-btn', function() {
            var id = $(this).data('id'), examHeld = $(this).data('exam-held'),
                  pub = $(this).data('pub'), issue = $(this).data('issue');
            $('#academics-22-26-eh-edit-id').val(id);
            $('#academics-22-26-eh-edit-exam-held').val(examHeld);
            $('#academics-22-26-eh-edit-date-publication').val(pub);
            $('#academics-22-26-eh-edit-date-issue').val(issue);
            $('#academics-22-26-eh-edit-modal').modal('show');
        });

        $(document).on('submit', '#academics-22-26-eh-edit-form', function(e) {
            e.preventDefault();
            var id = $('#academics-22-26-eh-edit-id').val();
            var btn = $(this).find('button[type="submit"]');
            btn.prop('disabled', true).html('<i class="bi bi-hourglass-split me-1"></i>Updating...');
            $.ajax({
                url: '{{ url("academics-22-26/exam-held") }}/' + id,
                method: 'PATCH',
                contentType: 'application/json',
                data: JSON.stringify({
                    _token: '{{ csrf_token() }}',
                    exam_held: $('#academics-22-26-eh-edit-exam-held').val(),
                    date_of_publication: $('#academics-22-26-eh-edit-date-publication').val(),
                    date_of_issue: $('#academics-22-26-eh-edit-date-issue').val()
                }),
                success: function(r) {
                    btn.prop('disabled', false).html('<i class="bi bi-check-lg me-1"></i>Update');
                    if (r.status === 'success') {
                        $('#academics-22-26-eh-edit-modal').modal('hide');
                        $('#academics-22-26-eh-save-msg').html('<div class="alert alert-success fze py-2 mb-0"><i class="bi bi-check-circle me-2"></i>Updated successfully!</div>');
                        setTimeout(function() { $('#academics-22-26-eh-save-msg').html(''); }, 3000);
                        loadAcademics226ExamHeld();
                    }
                },
                error: function(xhr) {
                    btn.prop('disabled', false).html('<i class="bi bi-check-lg me-1"></i>Update');
                    var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Update failed.';
                    alert(msg);
                }
            });
        });

        // ── Old Exam Held: Delete ──
        $(document).on('click', '.academics-22-26-exam-delete-btn', function() {
            if (!confirm('Delete this entry?')) return;
            var id = $(this).data('id'), btn = $(this);
            btn.prop('disabled', true);
            $.ajax({
                url: '{{ url("academics-22-26/exam-held") }}/' + id,
                method: 'DELETE',
                data: { _token: '{{ csrf_token() }}' },
                success: function(r) {
                    if (r.status === 'success') {
                        btn.closest('tr').fadeOut(300, function() { $(this).remove(); });
                        loadAcademics226ExamHeld();
                    }
                },
                error: function() { btn.prop('disabled', false); alert('Delete failed.'); }
            });
        });

        // ═══════════════════════════════════════════════════════════════
        // ACADEMICS 22-26 - EDIT / DELETE HANDLERS
        // ═══════════════════════════════════════════════════════════════

        // ── SESSION: Edit ──
        $(document).on('click', '.academics-22-26-session-edit-btn', function() {
            var btn = $(this);
            $('#edit-session-226-id').val(btn.data('id'));
            $('#edit-session-226-name').val(btn.data('name'));
            $('#edit-session-226-start').val(formatDateForDisplay(btn.data('start')));
            $('#edit-session-226-end').val(formatDateForDisplay(btn.data('end')));
            $('.edit-session-226-result').empty();
            $('#edit-session-226-modal').modal('show');
        });

        // ── SESSION: Delete ──
        $(document).on('click', '.academics-22-26-session-delete-btn', function() {
            if (!confirm('Delete this session? This cannot be undone.')) return;
            var id = $(this).data('id');
            $.ajax({
                url: '{{ url("academics-22-26/session") }}/' + id,
                method: 'DELETE',
                data: { _token: '{{ csrf_token() }}' },
                success: function() { loadAcademics226Sessions(); },
                error: function() { alert('Failed to delete session.'); }
            });
        });

        // ── BATCH SCHEDULE: Edit ──
        $(document).on('click', '.academics-22-26-batch-edit-btn', function() {
            var btn = $(this);
            $('#edit-batch-226-id').val(btn.data('id'));
            $('#edit-batch-226-dept').val(btn.data('dept'));
            $('#edit-batch-226-course').val(btn.data('course'));
            $('#edit-batch-226-session').val(btn.data('session'));
            $('#edit-batch-226-month').val(btn.data('month'));
            $('#edit-batch-226-status').val(btn.data('status'));
            $('.edit-batch-226-result').empty();
            $('#edit-batch-226-modal').modal('show');
        });

        $(document).on('submit', '#edit-batch-226-form', function(e) {
            e.preventDefault();
            var id = $('#edit-batch-226-id').val();
            var $form = $(this);
            var btn = $form.find('button[type="submit"]');
            btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span>');
            $.ajax({
                url: '{{ url("academics-22-26/batches") }}/' + id,
                method: 'PATCH',
                data: $form.serialize(),
                success: function(r) {
                    $('#edit-batch-226-modal').modal('hide');
                    loadAcademics226BatchSchedules();
                },
                error: function(xhr) {
                    var msg = 'Something went wrong.';
                    if (xhr.responseJSON && xhr.responseJSON.message) msg = xhr.responseJSON.message;
                    $form.find('.edit-batch-226-result').html('<div class="alert alert-danger fze alert-dismissible fade show"><strong>' + msg + '</strong><button type="button" class="btn-close shadow-none" data-bs-dismiss="alert"></button></div>');
                },
                complete: function() { btn.prop('disabled', false).html('<i class="bi bi-save me-1"></i>Update'); }
            });
        });

        // ── BATCH SCHEDULE: Delete ──
        $(document).on('click', '.academics-22-26-batch-delete-btn', function() {
            if (!confirm('Delete this batch schedule?')) return;
            var btn = $(this);
            var course = btn.data('course');
            var session = btn.data('session');
            btn.prop('disabled', true);
            $.ajax({
                url: '{{ route("academics-22-26-delete-batch") }}',
                method: 'DELETE',
                data: { _token: '{{ csrf_token() }}', course: course, session: session },
                success: function() {
                    btn.prop('disabled', false);
                    loadAcademics226BatchSchedules(); // silently refresh via view API, no page reload
                },
                error: function() {
                    btn.prop('disabled', false);
                    alert('Failed to delete.');
                }
            });
        });

        // ── Old Occupied: Department → Course ──
        $(document).on('change', '#academics-22-26-occ-dept', function() {
            var dept = $(this).val();
            $('#academics-22-26-occ-course').html('<option value="">Choose Course</option>');
            $('#academics-22-26-occ-session').html('<option value="">Choose Department & Course First</option>');
            $('#academics-22-26-occ-year').html('<option value="">Select Session First</option>');
            $('#academics-22-26-occ-month').html('<option value="">Select Course & Session First</option>');
            $('.226-seat-availability-msg').text('');
            if (!dept) return;
            $.ajax({
                url: '{{ route("academics-22-26-fetch-courses-by-dept") }}',
                method: 'POST',
                data: { _token: '{{ csrf_token() }}', department: dept },
                success: function(res) {
                    $('#academics-22-26-occ-course').html('<option value="">Choose Course</option>');
                    if (res.courses && res.courses.length > 0) {
                        $.each(res.courses, function(i, c) {
                            $('#academics-22-26-occ-course').append('<option value="' + (c.course || c.short_name) + '">' + (c.course || c.short_name) + '</option>');
                        });
                    }
                }
            });
        });

        // ── Old Occupied: Course → Load Sessions ──
        $(document).on('change', '#academics-22-26-occ-course', function() {
            var course = $(this).val();
            var $s = $('#academics-22-26-occ-session');
            $s.html('<option value="">Loading sessions...</option>');
            $('#academics-22-26-occ-year').html('<option value="">Select Session First</option>');
            $('#academics-22-26-occ-month').html('<option value="">Select Course & Session First</option>');
            $('.226-seat-availability-msg').text('');
            if (!course) {
                $s.html('<option value="">Choose Department & Course First</option>');
                return;
            }
            $.get('{{ route("academics-22-26-fetch-sessions-for-batch") }}', { course: course, source: 'occupied' }, function(data) {
                if (!Array.isArray(data) || data.length === 0) {
                    $s.html('<option value="">All sessions added for this course</option>');
                    return;
                }
                var opts = '<option value="">Choose Session</option>';
                $.each(data, function(i, s) {
                    opts += '<option value="' + s.session_name + '">' + s.session_name + '</option>';
                });
                if (opts === '<option value="">Choose Session</option>') {
                    opts = '<option value="">All sessions added for this course</option>';
                }
                $s.html(opts);
            }).fail(function() {
                $s.html('<option value="">Unable to load sessions</option>');
            });
        });

        // ── Old Occupied: Session → Populate Year from session name ──
        $(document).on('change', '#academics-22-26-occ-session', function() {
            var session = $(this).val();
            var yrHtml = '<option value="">Choose Year</option>';
            if (session) {
                var parts = session.split('-');
                // Expand abbreviated years: "2024-25" → "2024", "2025"
                var base = '';
                $.each(parts, function(i, p) { p = p.trim(); if (/^\d{4}$/.test(p)) { base = p; } });
                $.each(parts, function(i, p) {
                    p = instExpandSessionYear(p, base);
                    if (/^\d{4}$/.test(p)) {
                        yrHtml += '<option value="' + p + '">' + p + '</option>';
                    }
                });
            }
            if (yrHtml === '<option value="">Choose Year</option>') {
                yrHtml = '<option value="">Select Session First</option>';
            }
            $('#academics-22-26-occ-year').html(yrHtml);
            loadOccupied226BatchMonths();
        });

        // ── Old Occupied: Course/Session → Load Months from Batch Data ──
        function loadOccupied226BatchMonths() {
            var department = $('#academics-22-26-occ-dept').val();
            var course = $('#academics-22-26-occ-course').val();
            var session = $('#academics-22-26-occ-session').val();
            if (!department || !course || !session) {
                $('#academics-22-26-occ-month').html('<option value="">Select Course & Session First</option>');
                return;
            }
            $('#academics-22-26-occ-month').html('<option value="">Loading months...</option>');
            $.get('{{ route("academics-22-26-get-batch-months") }}', { department: department, course: course, session: session }, function(res) {
                if (res.success && res.batches && res.batches.length > 0) {
                    var configured = res.configured_months || [];
                    var opts = '<option value="">Select Month</option>';
                    $.each(res.batches, function(i, m) {
                        // Hide months that are already configured in occupied_old
                        if (configured.indexOf(m) === -1) {
                            opts += '<option value="' + m + '">' + m + '</option>';
                        }
                    });
                    // If after removing configured months, none remain
                    if (opts === '<option value="">Select Month</option>') {
                        opts = '<option value="">All months added for this session</option>';
                    }
                    $('#academics-22-26-occ-month').html(opts);
                } else {
                    $('#academics-22-26-occ-month').html('<option value="">No batch months configured</option>');
                }
            }).fail(function() {
                $('#academics-22-26-occ-month').html('<option value="">Error loading months</option>');
            });
        }

        // ── Old Occupied: Live Seat Availability Check ──
        $(document).on('change', '#academics-22-26-occ-course, #academics-22-26-occ-session, #academics-22-26-occ-month', function() {
            var course  = $('#academics-22-26-occ-course').val();
            var session = $('#academics-22-26-occ-session').val();
            var month   = $('#academics-22-26-occ-month').val();
            var $msg    = $('.226-seat-availability-msg');
            if (!course) { $msg.text(''); return; }
            $.get('{{ route("academics-22-26-check-seat") }}', { course: course, session: session, month: month }, function(r) {
                if (r.total === null) {
                    $msg.removeClass('text-danger text-success text-warning').addClass('text-muted').text(r.message);
                } else if (r.is_full) {
                    $msg.removeClass('text-muted text-success text-warning').addClass('text-danger').text('\u26A0 ' + r.message);
                } else if (r.available <= Math.ceil(r.total * 0.1)) {
                    $msg.removeClass('text-muted text-success text-danger').addClass('text-warning').text('\u26A1 Only ' + r.available + ' seat(s) left of ' + r.total);
                } else {
                    $msg.removeClass('text-muted text-danger text-warning').addClass('text-success').text('\u2713 ' + r.available + ' of ' + r.total + ' seat(s) available');
                }
            });
        });

        // ── Old Occupied: Submit Form ──
        $(document).on('submit', '#academics-22-26-add-occupied-form', function(e) {
            e.preventDefault();
            var $result = $('.academics-22-26-add-occupied-result');
            $.ajax({
                url: '{{ route("academics-22-26-add-occupied") }}',
                method: 'POST',
                data: $(this).serialize(),
                success: function(r) {
                    if (r.status === 'success') {
                        $result.html('<div class="alert alert-success alert-dismissible fade show fze"><strong>' + r.message + '</strong><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>');
                        $('#academics-22-26-add-occupied-form')[0].reset();
                        $('#academics-22-26-occ-course').html('<option value="">Choose Department First</option>');
                        $('#academics-22-26-occ-year').html('<option value="">Select Session First</option>');
                        $('#academics-22-26-occ-month').html('<option value="">Select Course & Session First</option>');
                        $('.226-seat-availability-msg').text('');
                        loadAcademics226Occupied();
                        setTimeout(function(){ $result.find('.alert').alert('close'); }, 3000);
                    }
                },
                error: function(xhr) {
                    var msg = xhr.responseJSON ? (xhr.responseJSON.message || JSON.stringify(xhr.responseJSON.errors || {})) : 'An error occurred.';
                    $result.html('<div class="alert alert-danger alert-dismissible fade show fze"><strong>' + msg + '</strong><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>');
                }
            });
        });

        // ── Old Occupied: Filters + Refresh ──
        $(document).on('change', '#academics-22-26-occ-dept-filter, #academics-22-26-occ-session-filter', function() {
            loadAcademics226Occupied();
        });
        $(document).on('click', '#academics-22-26-occ-refresh-btn', function() {
            loadAcademics226Occupied();
        });

        // ── Old Occupied: Load Table ──
        function loadAcademics226Occupied() {
            var dept    = $('#academics-22-26-occ-dept-filter').val();
            var session = $('#academics-22-26-occ-session-filter').val();
            var tbody = $('#academics-22-26-occ-tbody');
            var empty = $('#academics-22-26-occ-empty');
            tbody.html('<tr><td colspan="11" class="text-center fze py-3">Loading...</td></tr>');
            empty.hide();
            $.get('{{ route("academics-22-26-fetch-occupied") }}', { department: dept, session: session }, function(r) {
                tbody.empty();
                if (r.status == 200 && r.data.length) {
                    $.each(r.data, function(i, item) {
                        var statusBadge = item.is_full
                            ? '<span class="badge bg-danger fze">Full</span>'
                            : (item.available <= Math.ceil(item.total_seats * 0.1)
                                ? '<span class="badge bg-warning text-dark fze">Almost Full</span>'
                                : '<span class="badge bg-success fze">Available</span>');
                        var editBtn = '<button class="btn btn-sm btn-primary shadow-none border-0 fze academics-22-26-occ-edit-btn me-1" data-id="' + item.id + '" data-dept="' + item.department + '" data-course="' + item.course + '" data-session="' + item.session + '" data-year="' + (item.year || '') + '" data-month="' + item.month + '" data-total="' + item.total_seats + '" data-filled="' + (item.filled_seats || 0) + '"><i class="bi bi-pencil"></i></button>';
                        var deleteBtn = '<button class="btn btn-sm btn-danger shadow-none border-0 fze academics-22-26-occ-delete-btn" data-id="' + item.id + '"><i class="bi bi-trash"></i></button>';
                        tbody.append(
                            '<tr>' +
                            '<td class="text-center fze">' + (i + 1) + '</td>' +
                            '<td class="text-capitalize fze">' + item.department + '</td>' +
                            '<td class="text-capitalize fze">' + item.course + '</td>' +
                            '<td class="text-capitalize fze">' + item.session + '</td>' +
                            '<td class="text-center fze">' + (item.year || '-') + '</td>' +
                            '<td class="text-capitalize fze">' + item.month + '</td>' +
                            '<td class="text-center fze fw-bold">' + item.total_seats + '</td>' +
                            '<td class="text-center fze">' + item.occupied + '</td>' +
                            '<td class="text-center fze fw-bold ' + (item.is_full ? 'text-danger' : 'text-success') + '">' + item.available + '</td>' +
                            '<td class="text-center">' + statusBadge + '</td>' +
                            '<td class="text-center">' + editBtn + deleteBtn + '</td>' +
                            '</tr>'
                        );
                    });
                } else {
                    tbody.html('');
                    empty.show();
                }
            }).fail(function() {
                tbody.html('<tr><td colspan="11" class="text-center fze text-danger py-4"><i class="bi bi-exclamation-triangle me-2"></i>Failed to load data.</td></tr>');
            });
        }

        // ── Old Occupied: Edit Button ──
        $(document).on('click', '.academics-22-26-occ-edit-btn', function() {
            var btn = $(this);
            $('#edit-occupied-226-id').val(btn.data('id'));
            $('#edit-occupied-226-dept').val(btn.data('dept'));
            $('#edit-occupied-226-course').val(btn.data('course'));
            $('#edit-occupied-226-session').val(btn.data('session'));
            $('#edit-occupied-226-year').val(btn.data('year'));
            $('#edit-occupied-226-month').val(btn.data('month'));
            $('#edit-occupied-226-total').val(btn.data('total'));
            $('#edit-occupied-226-filled').val(btn.data('filled'));
            $('.edit-occupied-226-result').empty();
            $('#edit-occupied-226-modal').modal('show');
        });

        // ── Old Occupied: Edit Form Submit ──
        $(document).on('submit', '#edit-occupied-226-form', function(e) {
            e.preventDefault();
            var id = $('#edit-occupied-226-id').val();
            var $form = $(this);
            var btn = $form.find('button[type="submit"]');
            btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span>');
            $.ajax({
                url: '{{ url("academics-22-26/occupied") }}/' + id,
                method: 'PATCH',
                data: $form.serialize(),
                success: function(r) {
                    $('#edit-occupied-226-modal').modal('hide');
                    loadAcademics226Occupied();
                },
                error: function(xhr) {
                    var msg = 'Something went wrong.';
                    if (xhr.responseJSON && xhr.responseJSON.message) msg = xhr.responseJSON.message;
                    $form.find('.edit-occupied-226-result').html('<div class="alert alert-danger fze alert-dismissible fade show"><strong>' + msg + '</strong><button type="button" class="btn-close shadow-none" data-bs-dismiss="alert"></button></div>');
                },
                complete: function() { btn.prop('disabled', false).html('<i class="bi bi-save me-1"></i>Update'); }
            });
        });

        // ── Old Occupied: Delete ──
        $(document).on('click', '.academics-22-26-occ-delete-btn', function() {
            if (!confirm('Delete this occupied record?')) return;
            var id = $(this).data('id');
            $.ajax({
                url: '{{ url("academics-22-26/occupied") }}/' + id,
                method: 'DELETE',
                data: { _token: '{{ csrf_token() }}' },
                success: function() { loadAcademics226Occupied(); },
                error: function() { alert('Failed to delete.'); }
            });
        });

        // ── Load old occupied on nav click ──
        $(document).on('click', '.nav-academics-22-26-occupied', function() { refresh226DepartmentDropdowns(); loadAcademics226Occupied(); });

        // ── EXAM HELD: Edit ──

    // ========== OLD STUDENT MARKSHEET PENDING/APPROVED ==========

    // Load the admin old-student marks entry list (approved students still pending
    // marks entry). Refreshes the server-rendered table so a student whose marks
    // were just entered (auto-approved) disappears without a page reload.
    function loadAdminOldMarksEntryTable() {
        $.get('{{ route("admin-old-marks-entry-list") }}', { _t: Date.now() }, function(response) { // _t busts browser cache
            if (response.status === 200 && response.students) {
                let html = '';
                if (response.students.length > 0) {
                    response.students.forEach(function(stu, index) {
                        html += '<tr>';
                        html += '<th scope="row" class="text-capitalize fze main-font">' + (index + 1) + '</th>';
                        html += '<td class="text-capitalize fze main-font text-center">' + stu.enrollment_no + '</td>';
                        html += '<td class="text-capitalize fze main-font text-center">' + (stu.old_name || '-') + '</td>';
                        html += '<td class="text-capitalize fze main-font text-center">' + (stu.old_course || '-') + '</td>';
                        html += '<td class="text-capitalize fze main-font text-center">' + (stu.old_centre || '-') + '</td>';
                        html += '<td class="text-capitalize fze main-font text-center">';
                        html += '<a href="{{ route("admin-old-marksheet-edit", "") }}/' + stu.enrollment_no + '" class="btn btn-outline-info shadow-none fze" target="_blank" rel="noopener noreferrer" title="Enter Marks (Auto-Approved)"><i class="fa-solid fa-file-invoice me-1"></i>Enter Marks</a>';
                        html += '</td>';
                        html += '</tr>';
                    });
                } else {
                    html = '<tr><td colspan="6" class="text-center text-muted fze py-4">No old students pending marks entry — all marksheets approved.</td></tr>';
                }
                $('#admin-old-marks-entry-tbody').html(html);
                paginateOldTables();
            }
        });
    }

    // Load old marksheet pending table
    function loadOldMarksheetPendingTable() {
        const institute = $('#old-stu-marksheet-pending-institute-filter').val();
        const search = $('#old-stu-marksheet-pending-search-input').val();

        showMarksheetTableLoading('#old-stu-marksheet-pending-tbody', '#old-stu-marksheet-pending-empty', 6);

        $.ajax({
            url: '{{ route("admin-old-marksheet-pending") }}',
            type: 'GET',
            data: { institute: institute, search: search, _t: Date.now() },
            success: function(response) {
                if (response.status === 200 && response.students && response.students.length > 0) {
                    let html = '';
                    response.students.forEach(function(stu, index) {
                        const fullName = (stu.old_name || '-');
                        html += '<tr>';
                        html += '<td class="text-center fze">' + (index + 1) + '</td>';
                        html += '<td class="fze">' + stu.enrollment_no + '</td>';
                        html += '<td class="fze">' + fullName + '</td>';
                        html += '<td class="fze">' + (stu.old_centre || '-') + '</td>';
                        html += '<td class="fze">' + (stu.old_course || '-') + '</td>';
                        html += '<td>';
                        html += '<div class="d-flex flex-column align-items-center gap-1" style="min-width:240px;">';
                        stu.semesters.forEach(function(sem) {
                            const subAt = sem.submitted_at ? new Date(sem.submitted_at).toLocaleDateString('en-IN', { day: '2-digit', month: 'short', year: 'numeric' }) : '-';
                            html += '<div class="d-flex justify-content-center align-items-center gap-1 flex-wrap">';
                            html += '<span class="badge bg-info text-dark fze" title="Semester">' + sem.syllabus_year + '</span>';
                            html += '<a href="{{ url("admin/old-marksheet/semester/view") }}/' + sem.semester_id + '" target="_blank" class="btn btn-sm btn-info fze" title="View ' + sem.syllabus_year + ' marksheet | Submitted: ' + subAt + '"><i class="bi bi-eye"></i></a>';
                            html += '<button class="btn btn-sm btn-success fze old-approve-sem-btn" data-semester-id="' + sem.semester_id + '" title="Approve ' + sem.syllabus_year + '"><i class="bi bi-check-circle me-1"></i>Approve</button>';
                            html += '<button class="btn btn-sm btn-danger fze old-reject-sem-btn" data-semester-id="' + sem.semester_id + '" title="Reject ' + sem.syllabus_year + '"><i class="bi bi-x-circle me-1"></i>Reject</button>';
                            html += '</div>';
                        });
                        html += '</div>';
                        html += '</td></tr>';
                    });
                    $('#old-stu-marksheet-pending-tbody').html(html);
                    $('#old-stu-marksheet-pending-empty').hide();
                    paginateOldTables();
                } else {
                    $('#old-stu-marksheet-pending-tbody').html('');
                    $('#old-stu-marksheet-pending-empty').show();
                    paginateOldTables(); // destroy any stale DataTable so the custom empty state shows cleanly
                }
            },
            error: function() {
                $('#old-stu-marksheet-pending-tbody').html('<tr><td colspan="6" class="text-center fze text-danger py-4"><i class="bi bi-exclamation-triangle me-2"></i>Failed to load old marksheets.</td></tr>');
                $('#old-stu-marksheet-pending-empty').hide();
            }
        });
    }

    // Load old marksheet approved table
    function loadOldMarksheetApprovedTable() {        const institute = $('#old-stu-marksheet-approved-institute-filter').val();

        showMarksheetTableLoading('#old-stu-marksheet-approved-tbody', '#old-stu-marksheet-approved-empty', 6);

        $.ajax({
            url: '{{ route("admin-old-marksheet-approved") }}',
            type: 'GET',
            data: { institute: institute, _t: Date.now() },
            success: function(response) {
                if (response.status === 200 && response.students && response.students.length > 0) {
                    let html = '';
                    response.students.forEach(function(stu, index) {
                        const fullName = (stu.old_name || '-');
                        html += '<tr>';
                        html += '<td class="text-center fze">' + (index + 1) + '</td>';
                        html += '<td class="fze">' + stu.enrollment_no + '</td>';
                        html += '<td class="fze">' + fullName + '</td>';
                        html += '<td class="fze">' + (stu.old_centre || '-') + '</td>';
                        html += '<td class="fze">' + (stu.old_course || '-') + '</td>';
                        html += '<td class="text-center">';
                        html += '<div class="d-flex justify-content-center gap-3 flex-wrap">';
                        stu.semesters.forEach(function(sem) {
                            const tip = 'Statement of Marks — ' + sem.syllabus_year
                                + (sem.exam_held_date ? ' | Exam: ' + sem.exam_held_date : '')
                                + (sem.date_of_issue ? ' | Issue: ' + sem.date_of_issue : '');
                            html += '<div class="d-flex flex-column align-items-center gap-1">';
                            html += '<span class="badge bg-success fze" title="' + tip + '">' + sem.syllabus_year
                                + (sem.exam_held_date ? ' — Exam: ' + sem.exam_held_date : '') + '</span>';
                            html += '<a href="{{ url("admin/old-marksheet/semester/view") }}/' + sem.semester_id + '" target="_blank" class="btn btn-sm btn-success shadow-none fze" title="' + tip + '"><i class="bi bi-file-text me-1"></i> View Result</a>';
                            html += '</div>';
                        });
                        html += '</div>';
                        html += '</td></tr>';
                    });
                    $('#old-stu-marksheet-approved-tbody').html(html);
                    $('#old-stu-marksheet-approved-empty').hide();
                    paginateOldTables();
                } else {
                    $('#old-stu-marksheet-approved-tbody').html('');
                    $('#old-stu-marksheet-approved-empty').show();
                    paginateOldTables(); // destroy any stale DataTable so the custom empty state shows cleanly
                }
            },
            error: function() {
                $('#old-stu-marksheet-approved-tbody').html('<tr><td colspan="6" class="text-center fze text-danger py-4"><i class="bi bi-exclamation-triangle me-2"></i>Failed to load approved old marksheets.</td></tr>');
                $('#old-stu-marksheet-approved-empty').hide();
            }
        });
    }

    // Nav click: old marks entry (refresh server-rendered list)
    $(document).on('click', '.nav-admin-old-marksentry', function() {
        loadAdminOldMarksEntryTable();
    });

    // Cross-tab refresh: the admin marks-entry edit pages open in a NEW TAB and,
    // on Save & Auto-Approve, write 'gahsc_marks_entry_saved' to localStorage. That
    // fires a 'storage' event in THIS (dashboard) tab, so we refresh the matching
    // "marks entry" list and the just-approved student drops off — no page reload.
    window.addEventListener('storage', function(e) {
        if (e.key !== 'gahsc_marks_entry_saved' || !e.newValue) return;
        var val = String(e.newValue);
        if (val.indexOf('old:') === 0 && typeof loadAdminOldMarksEntryTable === 'function') {
            loadAdminOldMarksEntryTable();
        } else if (val.indexOf('226:') === 0 && typeof loadAdmin226MarksEntryTable === 'function') {
            loadAdmin226MarksEntryTable();
        }
    });

    // Nav click: old marksheet pending
    $(document).on('click', '.nav-old-student-marksheet-pending', function() {
        loadOldMarksheetPendingTable();
    });

    // Nav click: old marksheet approved
    $(document).on('click', '.nav-old-student-marksheet-approved', function() {
        loadOldMarksheetApprovedTable();
    });

    // Filter handlers for old marksheet pending
    $(document).on('change keyup', '#old-stu-marksheet-pending-institute-filter, #old-stu-marksheet-pending-search-input', function() {
        loadOldMarksheetPendingTable();
    });

    // Filter handlers for old marksheet approved
    $(document).on('change keyup', '#old-stu-marksheet-approved-institute-filter', function() {
        loadOldMarksheetApprovedTable();
    });

    // Old approve semester — open exam held selection modal (reuse same modal)
    $(document).on('click', '.old-approve-sem-btn', function() {
        const semesterId = $(this).data('semester-id');
        $('#approve-semester-id').val(semesterId);
        $('#approve-exam-held-select').html('<option value="">Loading exam held records...</option>');
        $('#approve-semester-modal-msg').html('');
        $('#approve-confirm-btn').prop('disabled', true);

        // Fetch exam held options from old endpoint
        $.ajax({
            url: '{{ url("admin/old-marksheet/exam-held-options") }}/' + semesterId,
            type: 'GET',
            success: function(response) {
                var records = response.exam_held_options || response.records || [];
                if (response.status === 200 && records.length > 0) {
                    let opts = '<option value="">-- Select Exam Held --</option>';
                    records.forEach(function(r) {
                        opts += '<option value="' + r.id + '">';
                        opts += 'Exam: ' + r.exam_held;
                        if (r.date_of_publication) opts += ' | Pub: ' + r.date_of_publication;
                        if (r.date_of_issue) opts += ' | Issue: ' + r.date_of_issue;
                        opts += '</option>';
                    });
                    $('#approve-exam-held-select').html(opts);
                    $('#approve-confirm-btn').prop('disabled', false);
                } else {
                    $('#approve-exam-held-select').html('<option value="">No Exam Held records found. Create one in Academics > Exam Held first.</option>');
                    $('#approve-confirm-btn').prop('disabled', true);
                }
            },
            error: function() {
                $('#approve-exam-held-select').html('<option value="">Error loading exam held records.</option>');
                $('#approve-semester-modal-msg').html('<div class="alert alert-danger fze">Failed to load exam held records.</div>');
            }
        });

        // Store context for approve confirmation
        $('#approve-confirm-btn').data('context', 'old');
        new bootstrap.Modal(document.getElementById('approveSemesterModal')).show();
    });

    // Old reject semester button
    $(document).on('click', '.old-reject-sem-btn', function() {
        const semesterId = $(this).data('semester-id');
        $('#reject-semester-id').val(semesterId);
        $('#reject-semester-reason').val('');
        $('.reject-semester-modal-result').html('');
        $('#confirm-reject-sem-btn').data('context', 'old');
        new bootstrap.Modal(document.getElementById('rejectSemesterModal')).show();
    });

    // ========== STUDENT 22-26 MARKSHEET PENDING/APPROVED ==========

    // Load the admin 22-26 marks entry list (approved students still pending
    // marks entry). Refreshes the server-rendered table so a student whose marks
    // were just entered (auto-approved) disappears without a page reload.
    function loadAdmin226MarksEntryTable() {
        $.get('{{ route("admin-226-marks-entry-list") }}', { _t: Date.now() }, function(response) { // _t busts browser cache
            if (response.status === 200 && response.students) {
                let html = '';
                if (response.students.length > 0) {
                    response.students.forEach(function(stu, index) {
                        html += '<tr>';
                        html += '<th scope="row" class="text-capitalize fze main-font">' + (index + 1) + '</th>';
                        html += '<td class="text-capitalize fze main-font text-center">' + stu.enrollment_no + '</td>';
                        html += '<td class="text-capitalize fze main-font text-center">' + (stu.old_name || '-') + '</td>';
                        html += '<td class="text-capitalize fze main-font text-center">' + (stu.old_course || '-') + '</td>';
                        html += '<td class="text-capitalize fze main-font text-center">' + (stu.old_centre || '-') + '</td>';
                        html += '<td class="text-capitalize fze main-font text-center">';
                        html += '<a href="{{ route("admin-226-marksheet-edit", "") }}/' + stu.enrollment_no + '" class="btn btn-outline-info shadow-none fze" target="_blank" rel="noopener noreferrer" title="Enter Marks (Auto-Approved)"><i class="fa-solid fa-file-invoice me-1"></i>Enter Marks</a>';
                        html += '</td>';
                        html += '</tr>';
                    });
                } else {
                    html = '<tr><td colspan="6" class="text-center text-muted fze py-4">No 22-26 students pending marks entry — all marksheets approved.</td></tr>';
                }
                $('#admin-226-marks-entry-tbody').html(html);
                paginateOldTables();
            }
        });
    }

    // Load 22-26 marksheet pending table
    function load226MarksheetPendingTable() {
        const institute = $('#stu226-marksheet-pending-institute-filter').val();
        const search = $('#stu226-marksheet-pending-search-input').val();

        showMarksheetTableLoading('#stu226-marksheet-pending-tbody', '#stu226-marksheet-pending-empty', 6);

        $.ajax({
            url: '{{ route("admin-226-marksheet-pending") }}',
            type: 'GET',
            data: { institute: institute, search: search, _t: Date.now() },
            success: function(response) {
                if (response.status === 200 && response.students && response.students.length > 0) {
                    let html = '';
                    response.students.forEach(function(stu, index) {
                        const fullName = (stu.old_name || '-');
                        html += '<tr>';
                        html += '<td class="text-center fze">' + (index + 1) + '</td>';
                        html += '<td class="fze">' + stu.enrollment_no + '</td>';
                        html += '<td class="fze">' + fullName + '</td>';
                        html += '<td class="fze">' + (stu.old_centre || '-') + '</td>';
                        html += '<td class="fze">' + (stu.old_course || '-') + '</td>';
                        html += '<td>';
                        html += '<div class="d-flex flex-column align-items-center gap-1" style="min-width:240px;">';
                        stu.semesters.forEach(function(sem) {
                            const subAt = sem.submitted_at ? new Date(sem.submitted_at).toLocaleDateString('en-IN', { day: '2-digit', month: 'short', year: 'numeric' }) : '-';
                            html += '<div class="d-flex justify-content-center align-items-center gap-1 flex-wrap">';
                            html += '<span class="badge bg-info text-dark fze" title="Semester">' + sem.syllabus_year + '</span>';
                            html += '<a href="{{ url("admin/student-226-marksheet/semester/view") }}/' + sem.semester_id + '" target="_blank" class="btn btn-sm btn-info fze" title="View ' + sem.syllabus_year + ' marksheet | Submitted: ' + subAt + '"><i class="bi bi-eye"></i></a>';
                            html += '<button class="btn btn-sm btn-success fze approve-226-sem-btn" data-semester-id="' + sem.semester_id + '" title="Approve ' + sem.syllabus_year + '"><i class="bi bi-check-circle me-1"></i>Approve</button>';
                            html += '<button class="btn btn-sm btn-danger fze reject-226-sem-btn" data-semester-id="' + sem.semester_id + '" title="Reject ' + sem.syllabus_year + '"><i class="bi bi-x-circle me-1"></i>Reject</button>';
                            html += '</div>';
                        });
                        html += '</div>';
                        html += '</td></tr>';
                    });
                    $('#stu226-marksheet-pending-tbody').html(html);
                    $('#stu226-marksheet-pending-empty').hide();
                    paginateOldTables();
                } else {
                    $('#stu226-marksheet-pending-tbody').html('');
                    $('#stu226-marksheet-pending-empty').show();
                    paginateOldTables();
                }
            },
            error: function() {
                $('#stu226-marksheet-pending-tbody').html('<tr><td colspan="6" class="text-center fze text-danger py-4"><i class="bi bi-exclamation-triangle me-2"></i>Failed to load 22-26 marksheets.</td></tr>');
                $('#stu226-marksheet-pending-empty').hide();
            }
        });
    }

    // Load 22-26 marksheet approved table
    function load226MarksheetApprovedTable() {        const institute = $('#stu226-marksheet-approved-institute-filter').val();

        showMarksheetTableLoading('#stu226-marksheet-approved-tbody', '#stu226-marksheet-approved-empty', 6);

        $.ajax({
            url: '{{ route("admin-226-marksheet-approved") }}',
            type: 'GET',
            data: { institute: institute, _t: Date.now() },
            success: function(response) {
                if (response.status === 200 && response.students && response.students.length > 0) {
                    let html = '';
                    response.students.forEach(function(stu, index) {
                        const fullName = (stu.old_name || '-');
                        html += '<tr>';
                        html += '<td class="text-center fze">' + (index + 1) + '</td>';
                        html += '<td class="fze">' + stu.enrollment_no + '</td>';
                        html += '<td class="fze">' + fullName + '</td>';
                        html += '<td class="fze">' + (stu.old_centre || '-') + '</td>';
                        html += '<td class="fze">' + (stu.old_course || '-') + '</td>';
                        html += '<td class="text-center">';
                        html += '<div class="d-flex justify-content-center gap-3 flex-wrap">';
                        stu.semesters.forEach(function(sem) {
                            const tip = 'Statement of Marks — ' + sem.syllabus_year
                                + (sem.exam_held_date ? ' | Exam: ' + sem.exam_held_date : '')
                                + (sem.date_of_issue ? ' | Issue: ' + sem.date_of_issue : '');
                            html += '<div class="d-flex flex-column align-items-center gap-1">';
                            html += '<span class="badge bg-success fze" title="' + tip + '">' + sem.syllabus_year
                                + (sem.exam_held_date ? ' — Exam: ' + sem.exam_held_date : '') + '</span>';
                            html += '<a href="{{ url("admin/student-226-marksheet/semester/view") }}/' + sem.semester_id + '" target="_blank" class="btn btn-sm btn-success shadow-none fze" title="' + tip + '"><i class="bi bi-file-text me-1"></i> View Result</a>';
                            html += '</div>';
                        });
                        html += '</div>';
                        html += '</td></tr>';
                    });
                    $('#stu226-marksheet-approved-tbody').html(html);
                    $('#stu226-marksheet-approved-empty').hide();
                    paginateOldTables();
                } else {
                    $('#stu226-marksheet-approved-tbody').html('');
                    $('#stu226-marksheet-approved-empty').show();
                    paginateOldTables();
                }
            },
            error: function() {
                $('#stu226-marksheet-approved-tbody').html('<tr><td colspan="6" class="text-center fze text-danger py-4"><i class="bi bi-exclamation-triangle me-2"></i>Failed to load approved 22-26 marksheets.</td></tr>');
                $('#stu226-marksheet-approved-empty').hide();
            }
        });
    }

    // Nav click: 22-26 marksheet pending
    // Nav click: 22-26 marks entry (refresh server-rendered list)
    $(document).on('click', '.nav-admin-226-marksentry', function() {
        loadAdmin226MarksEntryTable();
    });

    $(document).on('click', '.nav-student-226-marksheet-pending', function() {
        load226MarksheetPendingTable();
    });

    // Nav click: 22-26 marksheet approved
    $(document).on('click', '.nav-student-226-marksheet-approved', function() {
        load226MarksheetApprovedTable();
    });

    // Filter handlers for 22-26 marksheet pending
    $(document).on('change keyup', '#stu226-marksheet-pending-institute-filter, #stu226-marksheet-pending-search-input', function() {
        load226MarksheetPendingTable();
    });

    // Filter handlers for 22-26 marksheet approved
    $(document).on('change keyup', '#stu226-marksheet-approved-institute-filter', function() {
        load226MarksheetApprovedTable();
    });

    // 22-26 approve semester — open exam held selection modal (reuse same modal)
    $(document).on('click', '.approve-226-sem-btn', function() {
        const semesterId = $(this).data('semester-id');
        $('#approve-semester-id').val(semesterId);
        $('#approve-exam-held-select').html('<option value="">Loading exam held records...</option>');
        $('#approve-semester-modal-msg').html('');
        $('#approve-confirm-btn').prop('disabled', true);

        $.ajax({
            url: '{{ url("admin/student-226-marksheet/exam-held-options") }}/' + semesterId,
            type: 'GET',
            success: function(response) {
                var records = response.exam_held_options || response.records || [];
                if (response.status === 200 && records.length > 0) {
                    let opts = '<option value="">-- Select Exam Held --</option>';
                    records.forEach(function(r) {
                        opts += '<option value="' + r.id + '">';
                        opts += 'Exam: ' + r.exam_held;
                        if (r.date_of_publication) opts += ' | Pub: ' + r.date_of_publication;
                        if (r.date_of_issue) opts += ' | Issue: ' + r.date_of_issue;
                        opts += '</option>';
                    });
                    $('#approve-exam-held-select').html(opts);
                    $('#approve-confirm-btn').prop('disabled', false);
                } else {
                    $('#approve-exam-held-select').html('<option value="">No Exam Held records found. Create one in Academics > Exam Held (22-26) first.</option>');
                    $('#approve-confirm-btn').prop('disabled', true);
                }
            },
            error: function() {
                $('#approve-exam-held-select').html('<option value="">Error loading exam held records.</option>');
                $('#approve-semester-modal-msg').html('<div class="alert alert-danger fze">Failed to load exam held records.</div>');
            }
        });

        // Store context for approve confirmation
        $('#approve-confirm-btn').data('context', '226');
        new bootstrap.Modal(document.getElementById('approveSemesterModal')).show();
    });

    // 22-26 reject semester button
    $(document).on('click', '.reject-226-sem-btn', function() {
        const semesterId = $(this).data('semester-id');
        $('#reject-semester-id').val(semesterId);
        $('#reject-semester-reason').val('');
        $('.reject-semester-modal-result').html('');
        $('#confirm-reject-sem-btn').data('context', '226');
        new bootstrap.Modal(document.getElementById('rejectSemesterModal')).show();
    });

</script>
