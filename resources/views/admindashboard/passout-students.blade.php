<x-DefaultLayout subheading="Admin">
    <section id="dashboard">
        <div class="row h-100">
            <div class="col-md-2">
                @include('admindashboard.admin-navsubmenu')
            </div>
            <div class="col-md-10 vh-100 overflow-auto">
                <div class="p-3">
                    <h4 class="main-font fw-bold fze-4 mb-3 text-capitalize" style="color:{{ brand('primary', '#7a0202') }};">passout students management</h4>

                    {{-- Direct Passout --}}
                    <div class="card border-0 bg-light shadow mb-4">
                        <div class="card-body">
                            <h5 class="text-capitalize main-font fze fw-bold mb-3" style="color:{{ brand('primary', '#7a0202') }};"><i class="bi bi-person-check me-2"></i>direct passout</h5>
                            <div class="passout-direct-result mb-2"></div>
                            <div class="row">
                                <div class="col-md-6 mb-2">
                                    <label class="form-label fze main-font text-capitalize">filter by institute</label>
                                    <select id="passout-institute-filter" class="form-select shadow-none fze main-font">
                                        <option value="">All Institutes / Admin-Direct Students</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <label class="form-label fze main-font text-capitalize">search student</label>
                                    <input type="text" id="passout-search-input" class="form-control shadow-none fze main-font" placeholder="Enrollment No. or Name (min 2 chars)">
                                </div>
                            </div>
                            <div id="passout-search-results"></div>
                            <div id="eligibility-result" class="mt-3" style="display:none;"></div>
                        </div>
                    </div>

                    {{-- Pending Requests --}}
                    <div class="card border-0 bg-light shadow mb-4">
                        <div class="card-body">
                            <h5 class="text-capitalize main-font fze fw-bold mb-3" style="color:{{ brand('primary', '#7a0202') }};"><i class="bi bi-hourglass-split me-2"></i>pending requests</h5>
                            <div class="table-responsive" id="passout-pending-table">
                                <table class="table table-bordered table-hover table-striped">
                                    <thead><tr><th class="fze main-font text-capitalize text-center">enrollment no</th><th class="fze main-font text-capitalize text-center">name</th><th class="fze main-font text-capitalize text-center">course</th><th class="fze main-font text-capitalize text-center">institute</th><th class="fze main-font text-capitalize text-center">type</th><th class="fze main-font text-capitalize text-center">date</th><th class="fze main-font text-capitalize text-center">actions</th></tr></thead>
                                    <tbody><tr><td colspan="7" class="text-center fze main-font text-muted">Loading...</td></tr></tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    {{-- Approved --}}
                    <div class="card border-0 bg-light shadow mb-4">
                        <div class="card-body">
                            <h5 class="text-capitalize main-font fze fw-bold mb-3" style="color:{{ brand('primary', '#7a0202') }};"><i class="bi bi-check-circle me-2"></i>approved passouts</h5>
                            <div class="table-responsive" id="passout-approved-table">
                                <table class="table table-bordered table-hover table-striped">
                                    <thead><tr><th class="fze main-font text-capitalize text-center">enrollment no</th><th class="fze main-font text-capitalize text-center">name</th><th class="fze main-font text-capitalize text-center">course</th><th class="fze main-font text-capitalize text-center">% | division</th><th class="fze main-font text-capitalize text-center">date</th><th class="fze main-font text-capitalize text-center">documents</th></tr></thead>
                                    <tbody><tr><td colspan="6" class="text-center fze main-font text-muted">Loading...</td></tr></tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    {{-- Rejected --}}
                    <div class="card border-0 bg-light shadow">
                        <div class="card-body">
                            <h5 class="text-capitalize main-font fze fw-bold mb-3" style="color:{{ brand('primary', '#7a0202') }};"><i class="bi bi-x-circle me-2"></i>rejected</h5>
                            <div class="table-responsive" id="passout-rejected-table">
                                <table class="table table-bordered table-hover table-striped">
                                    <thead><tr><th class="fze main-font text-capitalize text-center">enrollment no</th><th class="fze main-font text-capitalize text-center">name</th><th class="fze main-font text-capitalize text-center">course</th><th class="fze main-font text-capitalize text-center">reason</th><th class="fze main-font text-capitalize text-center">date</th></tr></thead>
                                    <tbody><tr><td colspan="5" class="text-center fze main-font text-muted">Loading...</td></tr></tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Reject Modal --}}
    <div class="modal fade" id="rejectPassoutModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title main-font fze text-capitalize">reject passout</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="reject-passout-result mb-2"></div>
                    <input type="hidden" id="reject-passout-id">
                    <div class="mb-3">
                        <label class="form-label main-font fze text-capitalize">reason (min 10 chars)</label>
                        <textarea class="form-control main-font fze shadow-none" id="reject-passout-reason" rows="3" minlength="10" required></textarea>
                    </div>
                    <button class="btn web-btn-2 w-100 fze" id="confirm-reject-passout">confirm reject</button>
                </div>
            </div>
        </div>
    </div>

    @section('extrajs')
    <script>
        function loadInstituteFilter() {
            fetch('{{ route("admin-institutes-list") }}')
                .then(r => r.json())
                .then(function(data) {
                    var options = '<option value="">All Institutes / Admin-Direct Students</option>';
                    (data.institutes || []).forEach(function(inst) {
                        options += '<option value="' + inst.id + '">' + inst.institute_name + '</option>';
                    });
                    document.getElementById('passout-institute-filter').innerHTML = options;
                });
        }

        var passoutSearchTimer = null;
        document.getElementById('passout-search-input').addEventListener('input', function() {
            clearTimeout(passoutSearchTimer);
            var term = this.value.trim();
            var instituteId = document.getElementById('passout-institute-filter').value;
            if (term.length < 2 && !instituteId) {
                document.getElementById('passout-search-results').innerHTML = '';
                return;
            }
            passoutSearchTimer = setTimeout(function() {
                var params = new URLSearchParams({ query: term });
                if (instituteId) params.set('institute_id', instituteId);
                fetch('{{ route("admin-passout-search") }}?' + params.toString())
                    .then(r => r.json())
                    .then(function(data) {
                        var candidates = data.candidates || [];
                        if (candidates.length === 0) {
                            document.getElementById('passout-search-results').innerHTML = '<p class="fze main-font text-muted">No matching students found.</p>';
                            return;
                        }
                        var html = '<div class="list-group mt-2">';
                        candidates.forEach(function(c) {
                            html += '<button type="button" class="list-group-item list-group-item-action passout-candidate-pick fze main-font" data-enrollment="' + c.enrollment_no + '"><strong>' + c.name + '</strong> &mdash; ' + c.enrollment_no + (c.institute_name ? ' &mdash; ' + c.institute_name : ' &mdash; Admin Direct') + ' &mdash; ' + c.course_name + '</button>';
                        });
                        html += '</div>';
                        document.getElementById('passout-search-results').innerHTML = html;
                    });
            }, 350);
        });

        document.getElementById('passout-institute-filter').addEventListener('change', function() {
            document.getElementById('passout-search-input').dispatchEvent(new Event('input'));
        });

        $(document).on('click', '.passout-candidate-pick', function() {
            var enroll = $(this).data('enrollment');
            $('#passout-search-results').html('');
            fetch('{{ url("passout/check") }}/' + enroll)
                .then(r => r.json())
                .then(function(data) {
                    if (data.eligible) {
                        var preview = '';
                        if (data.result_preview) {
                            preview = '<p class="mb-1 mt-2"><strong>Result Preview:</strong> ' + data.result_preview.percentage + '% | ' + data.result_preview.division + ' | ' + data.result_preview.result + '</p>';
                        }
                        $('#eligibility-result').show().html('<div class="alert alert-success fze"><h6 class="fw-bold">Eligible for Passout</h6><p class="mb-1">Name: <strong>' + data.student.name + '</strong></p><p class="mb-1">Course: <strong>' + data.course_name + '</strong></p><p class="mb-1">Years: <strong>' + data.marksheet_years_entered + '/' + data.course_duration_years + '</strong></p>' + preview + '<button class="btn web-btn-2 btn-sm mt-2 confirm-direct-passout-btn fze" data-enrollment="' + enroll + '">Confirm Passout</button></div>');
                        $('.passout-direct-result').html('');
                    } else {
                        var reasons = (data.reasons_blocked || []).map(function(r) { return '<li>' + r + '</li>'; }).join('');
                        $('#eligibility-result').show().html('<div class="alert alert-danger fze"><h6 class="fw-bold">Not Eligible</h6><ul class="mb-0">' + reasons + '</ul></div>');
                        $('.passout-direct-result').html('');
                    }
                }).catch(function() {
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
                        loadAllPassoutTables();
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

        function renderPassoutTable(target, data, status) {
            if (!data || data.length === 0) {
                target.find('tbody').html('<tr><td colspan="8" class="text-center fze main-font text-muted">No ' + status + ' records.</td></tr>');
                return;
            }
            var rows = '';
            data.forEach(function(p) {
                if (status === 'pending') {
                    rows += '<tr><td class="fze main-font text-center">' + p.enrollment_no + '</td><td class="fze main-font text-center text-capitalize">' + p.student_name + '</td><td class="fze main-font text-center text-capitalize">' + p.course_name + '</td><td class="fze main-font text-center text-capitalize">' + p.institute_name + '</td><td class="fze main-font text-center text-capitalize">' + p.student_type + '</td><td class="fze main-font text-center">' + p.requested_at + '</td><td class="fze main-font text-center"><button class="btn btn-success btn-sm fze approve-passout-btn" data-id="' + p.id + '">Approve</button> <button class="btn btn-danger btn-sm fze reject-passout-btn" data-id="' + p.id + '">Reject</button></td></tr>';
                } else if (status === 'approved') {
                    rows += '<tr><td class="fze main-font text-center">' + p.enrollment_no + '</td><td class="fze main-font text-center text-capitalize">' + p.student_name + '</td><td class="fze main-font text-center text-capitalize">' + p.course_name + '</td><td class="fze main-font text-center">' + (p.percentage || '-') + '% | ' + (p.division || '-') + '</td><td class="fze main-font text-center">' + p.requested_at + '</td><td class="fze main-font text-center"><a href="{{ url("passout/consolidated-marksheet") }}/' + p.enrollment_no + '" target="_blank" class="btn btn-primary btn-sm fze">Marksheet</a> <a href="{{ url("passout/migration-card") }}/' + p.enrollment_no + '" target="_blank" class="btn btn-info btn-sm fze">Migration</a> <a href="{{ url("passout/transcript-card") }}/' + p.enrollment_no + '" target="_blank" class="btn btn-secondary btn-sm fze">Transcript</a></td></tr>';
                } else if (status === 'rejected') {
                    rows += '<tr><td class="fze main-font text-center">' + p.enrollment_no + '</td><td class="fze main-font text-center text-capitalize">' + p.student_name + '</td><td class="fze main-font text-center text-capitalize">' + p.course_name + '</td><td class="fze main-font text-center">' + (p.rejected_reason || '-') + '</td><td class="fze main-font text-center">' + p.requested_at + '</td></tr>';
                }
            });
            target.find('tbody').html(rows);
        }

        function loadAllPassoutTables() {
            fetch('{{ url("fetch-passout-students") }}?status=all')
                .then(r => r.json())
                .then(function(data) {
                    var passouts = data.passouts || [];
                    var pending = passouts.filter(function(p) { return p.status === 'pending'; });
                    var approved = passouts.filter(function(p) { return p.status === 'approved'; });
                    var rejected = passouts.filter(function(p) { return p.status === 'rejected'; });
                    renderPassoutTable($('#passout-pending-table'), pending, 'pending');
                    renderPassoutTable($('#passout-approved-table'), approved, 'approved');
                    renderPassoutTable($('#passout-rejected-table'), rejected, 'rejected');
                }).catch(function() {
                    $('#passout-pending-table tbody, #passout-approved-table tbody, #passout-rejected-table tbody').html('<tr><td colspan="8" class="text-center fze main-font text-danger">Failed to load data.</td></tr>');
                });
        }

        $(document).on('click', '.approve-passout-btn', function() {
            var id = $(this).data('id');
            if (!confirm('Approve this passout?')) return;
            var btn = $(this);
            btn.prop('disabled', true).text('...');
            fetch('{{ url("passout/approve") }}/' + id, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
            }).then(r => r.json()).then(function(data) {
                alert(data.message);
                btn.prop('disabled', false).text('Approve');
                loadAllPassoutTables();
            }).catch(function() { btn.prop('disabled', false).text('Approve'); });
        });

        $(document).on('click', '.reject-passout-btn', function() {
            $('#reject-passout-id').val($(this).data('id'));
            $('#reject-passout-reason').val('');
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
            fetch('{{ url("passout/reject") }}/' + id, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                body: JSON.stringify({ rejection_reason: reason })
            }).then(r => r.json()).then(function(data) {
                if (data.status === 200) {
                    $('.reject-passout-result').html('<div class="alert alert-success fze">' + data.message + '</div>');
                    setTimeout(function() { $('#rejectPassoutModal').modal('hide'); }, 1000);
                    loadAllPassoutTables();
                } else {
                    $('.reject-passout-result').html('<div class="alert alert-danger fze">' + data.message + '</div>');
                }
                btn.prop('disabled', false).text('Confirm Reject');
            }).catch(function() { btn.prop('disabled', false).text('Confirm Reject'); });
        });

        loadInstituteFilter();
        loadAllPassoutTables();
    </script>
    @endsection
</x-DefaultLayout>