<!-- Admin Renewal Management Section -->
<div class="admin-renewal-management-view-data">
<div class="card fze main-font mb-4 shadow-sm">
    <div class="card-header" style="background-color: #ffcbc8;">
        <h5 class="mb-0 fw-bold fze text-capitalize" style="color: {{ brand('primary', '#7a0202') }};"><i class="bi bi-arrow-repeat me-2"></i>institute renewal management</h5>
    </div>
    <div class="card-body">
        <ul class="nav nav-pills mb-3" id="renewalPills" role="tablist">
            <li class="nav-item">
                <button class="nav-link active main-font font-500 fze text-capitalize" id="renewal-pricing-tab" data-bs-toggle="pill" data-bs-target="#renewal-pricing-pane" role="tab">
                    <i class="bi bi-tag me-1"></i> pricing setup
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link main-font font-500 fze text-capitalize" id="renewal-requests-tab" data-bs-toggle="pill" data-bs-target="#renewal-requests-pane" role="tab">
                    <i class="bi bi-list-ul me-1"></i> pending requests
                </button>
            </li>
        </ul>

        <div class="tab-content">
            <div class="tab-pane fade show active" id="renewal-pricing-pane" role="tabpanel">
                <div class="mb-3">
                    <h6 class="main-font font-500 fze text-capitalize" style="color: {{ brand('primary', '#7a0202') }};">configure renewal plans & pricing</h6>
                    <p class="text-muted small main-font fze">These prices will apply to all institutes</p>
                </div>
                <div id="pricingContainer" class="mb-3"></div>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-sm main-font font-500 fze text-capitalize" style="background-color: #ffcbc8; color: {{ brand('primary', '#7a0202') }}; border: 1px solid #ffcbc8;" onclick="window.addPricingRow()">
                        <i class="bi bi-plus me-1"></i> add plan
                    </button>
                    <button type="button" class="btn btn-sm web-btn-2 main-font font-500 fze text-capitalize" onclick="window.savePricing()">
                        <i class="bi bi-save me-1"></i> save plans
                    </button>
                </div>
            </div>

            <div class="tab-pane fade" id="renewal-requests-pane" role="tabpanel">
                <div id="requestsContainer" class="text-center">
                    <p class="fze main-font text-muted"><i class="bi bi-arrow-repeat me-1"></i> Loading requests...</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Approval Modal -->
<div class="modal fade" id="approveRenewalModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header" style="background-color: #ffcbc8;">
                <h5 class="modal-title main-font font-500 fze text-capitalize" style="color: {{ brand('primary', '#7a0202') }};">approve renewal</h5>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body main-font">
                <p class="mb-2 fze"><strong>Institute:</strong> <span id="approveInstName"></span></p>
                <p class="mb-2 fze"><strong>Duration:</strong> <span id="approveDuration"></span> years</p>
                <p class="mb-3 fze"><strong>Amount:</strong> ₹<span id="approveAmount"></span></p>
                <label class="form-label small font-500 fze">Optional Note</label>
                <textarea class="form-control main-font fze shadow-none" id="approveNote" placeholder="Add note here..." rows="2"></textarea>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm main-font font-500 fze text-capitalize" style="background-color: #6c757d; color: white;" data-bs-dismiss="modal">cancel</button>
                <button type="button" class="btn btn-sm main-font font-500 fze text-capitalize" style="background-color: #28a745; color: white; border: none;" onclick="window.submitApprove()">
                    <i class="bi bi-check me-1"></i> approve
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Rejection Modal -->
<div class="modal fade" id="rejectRenewalModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header" style="background-color: #ffcbc8;">
                <h5 class="modal-title main-font font-500 fze text-capitalize" style="color: {{ brand('primary', '#7a0202') }};">reject renewal</h5>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body main-font">
                <p class="mb-2 fze"><strong>Institute:</strong> <span id="rejectInstName"></span></p>
                <p class="mb-2 fze"><strong>Duration:</strong> <span id="rejectDuration"></span> years</p>
                <p class="mb-3 fze"><strong>Amount:</strong> ₹<span id="rejectAmount"></span></p>
                <label class="form-label small font-500 fze">Reason for Rejection <span class="text-danger">*</span></label>
                <textarea class="form-control main-font fze shadow-none" id="rejectNote" placeholder="Enter rejection reason..." rows="2" required></textarea>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm main-font font-500 fze text-capitalize" style="background-color: #6c757d; color: white;" data-bs-dismiss="modal">cancel</button>
                <button type="button" class="btn btn-sm main-font font-500 fze text-capitalize" style="background-color: #dc3545; color: white; border: none;" onclick="window.submitReject()">
                    <i class="bi bi-x me-1"></i> reject
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Toast Notification -->
<div class="toast-container position-fixed bottom-0 end-0 p-3">
    <div id="renewalToast" class="toast shadow-sm" role="alert" aria-live="assertive" aria-atomic="true" style="background-color: #FFF9F9;">
        <div class="toast-header" id="renewalToastHeader" style="background-color: #ffcbc8;">
            <strong class="me-auto main-font fze text-capitalize" style="color: {{ brand('primary', '#7a0202') }};">notification</strong>
            <button type="button" class="btn-close shadow-none" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
        <div class="toast-body main-font fze" id="renewalToastBody"></div>
    </div>
</div>

<style>
.renewal-card {
    border-left: 3px solid #F59B29;
    transition: box-shadow 0.2s ease;
}
.renewal-card:hover { box-shadow: 0 4px 12px rgba({{ brand_rgb('primary', '122,2,2') }},0.1); }
.renewal-card.approved { border-left-color: #28a745; background-color: #f0f8f5; }
.renewal-card.rejected { border-left-color: #dc3545; background-color: #fdf5f5; }
.renewal-card.pending  { border-left-color: #F59B29; background-color: #fffbf0; }

/* Override Bootstrap nav-pills active state with project theme */
.nav-pills .nav-link {
    color: {{ brand('primary', '#7a0202') }};
    border-radius: 6px;
    transition: all 0.3s ease;
}
.nav-pills .nav-link:hover {
    background-color: #FFF9F9;
    color: {{ brand('primary', '#7a0202') }};
}
.nav-pills .nav-link.active {
    background-color: #ffcbc8 !important;
    color: {{ brand('primary', '#7a0202') }} !important;
}
</style>

<script>
let currentRenewalId = null;

window.showRenewalToast = function(message, type = 'info') {
    const toastEl     = document.getElementById('renewalToast');
    const toastHeader = document.getElementById('renewalToastHeader');
    const toastBody   = document.getElementById('renewalToastBody');

    let headerBg = '#ffcbc8';
    let textColor = '{{ brand('primary', '#7a0202') }}';

    if (type === 'success') { headerBg = '#d4edda'; textColor = '#155724'; }
    else if (type === 'error')   { headerBg = '#f8d7da'; textColor = '#721c24'; }
    else if (type === 'warning') { headerBg = '#fff3cd'; textColor = '#856404'; }

    toastHeader.style.backgroundColor = headerBg;
    toastHeader.innerHTML = `<strong class="me-auto main-font fze text-capitalize" style="color:${textColor};">${message}</strong><button type="button" class="btn-close shadow-none" data-bs-dismiss="toast"></button>`;
    toastBody.textContent = '';

    new bootstrap.Toast(toastEl).show();
};

document.getElementById('renewal-pricing-tab').addEventListener('click', function() { window.loadPricingPlans(); });
document.getElementById('renewal-requests-tab').addEventListener('click', function() { window.loadRenewalRequests(); });

window.addPricingRow = function(duration = '', price = '') {
    const container = document.getElementById('pricingContainer');
    const rowId     = 'pricing_' + Date.now();
    const html = `
        <div class="row mb-2 align-items-end" id="${rowId}">
            <div class="col-md-5">
                <input type="number" class="form-control form-control-sm main-font fze shadow-none" placeholder="Duration (years)" value="${duration}" min="1" data-duration>
            </div>
            <div class="col-md-5">
                <input type="number" class="form-control form-control-sm main-font fze shadow-none" placeholder="Price (₹)" value="${price}" min="0" step="0.01" data-price>
            </div>
            <div class="col-md-2">
                <button type="button" class="btn btn-sm fze text-capitalize" style="background-color: #dc3545; color: white;" onclick="$('#${rowId}').remove();">
                    <i class="bi bi-trash"></i>
                </button>
            </div>
        </div>
    `;
    container.insertAdjacentHTML('beforeend', html);
};

window.loadPricingPlans = function() {
    $.get('/admin/renewal/plans', function(response) {
        if (response.status === 200) {
            const container = document.getElementById('pricingContainer');
            container.innerHTML = '';
            response.plans.forEach(plan => { window.addPricingRow(plan.duration_years, plan.price); });
            if (response.plans.length === 0) {
                container.innerHTML = '<p class="text-muted main-font fze">No plans configured yet.</p>';
            }
        }
    });
};

window.savePricing = function() {
    const plans = [];
    document.querySelectorAll('#pricingContainer .row').forEach(row => {
        const duration = row.querySelector('[data-duration]')?.value;
        const price    = row.querySelector('[data-price]')?.value;
        if (duration && price) { plans.push({ duration_years: parseInt(duration), price: parseFloat(price) }); }
    });

    $.ajax({
        url: '/admin/renewal/plans',
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': $('meta[name="Csrf-token"]').attr('content') },
        data: JSON.stringify({ plans }),
        contentType: 'application/json',
        success: function(r) {
            window.showRenewalToast(r.message || 'Pricing saved successfully', 'success');
            window.loadPricingPlans();
        },
        error: function(e) {
            window.showRenewalToast(e.responseJSON?.message || 'Error saving pricing', 'error');
        }
    });
};

window.loadRenewalRequests = function() {
    const container = document.getElementById('requestsContainer');
    container.innerHTML = '<p class="fze main-font text-muted"><i class="bi bi-arrow-repeat me-1"></i> Loading...</p>';

    $.get('/admin/renewal/requests', function(response) {
        if (response.status === 200) {
            if (response.requests.length === 0) {
                container.innerHTML = '<p class="text-muted main-font fze">No pending requests</p>';
                return;
            }
            let html = '';
            response.requests.forEach(req => {
                html += `
                    <div class="card renewal-card mb-2 p-3 main-font shadow-sm">
                        <div class="row align-items-center">
                            <div class="col">
                                <strong class="fze" style="color: {{ brand('primary', '#7a0202') }};">${req.institute_name}</strong><br>
                                <small class="text-muted fze">${req.duration_years} years - ₹${parseFloat(req.amount).toFixed(2)}</small><br>
                                <small class="text-muted fze">Expiry: ${req.current_expiry_date}</small>
                            </div>
                            <div class="col-auto d-flex gap-2">
                                <button class="btn btn-sm font-500 fze text-capitalize" style="background-color: #28a745; color: white;" onclick="window.showApprove(${req.id}, '${req.institute_name}', ${req.duration_years}, ${req.amount})">
                                    <i class="bi bi-check"></i> approve
                                </button>
                                <button class="btn btn-sm font-500 fze text-capitalize" style="background-color: #dc3545; color: white;" onclick="window.showReject(${req.id}, '${req.institute_name}', ${req.duration_years}, ${req.amount})">
                                    <i class="bi bi-x"></i> reject
                                </button>
                            </div>
                        </div>
                    </div>
                `;
            });
            container.innerHTML = html;
        }
    });
};

window.showApprove = function(id, name, duration, amount) {
    currentRenewalId = id;
    document.getElementById('approveInstName').textContent = name;
    document.getElementById('approveDuration').textContent = duration;
    document.getElementById('approveAmount').textContent = parseFloat(amount).toFixed(2);
    document.getElementById('approveNote').value = '';
    new bootstrap.Modal(document.getElementById('approveRenewalModal')).show();
};

window.showReject = function(id, name, duration, amount) {
    currentRenewalId = id;
    document.getElementById('rejectInstName').textContent = name;
    document.getElementById('rejectDuration').textContent = duration;
    document.getElementById('rejectAmount').textContent = parseFloat(amount).toFixed(2);
    document.getElementById('rejectNote').value = '';
    new bootstrap.Modal(document.getElementById('rejectRenewalModal')).show();
};

window.submitApprove = function() {
    const note = document.getElementById('approveNote').value;
    $.ajax({
        url: `/admin/renewal/requests/${currentRenewalId}/approve`,
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': $('meta[name="Csrf-token"]').attr('content') },
        data: JSON.stringify({ admin_note: note }),
        contentType: 'application/json',
        success: function(r) {
            bootstrap.Modal.getInstance(document.getElementById('approveRenewalModal')).hide();
            window.showRenewalToast(r.message || 'Renewal approved successfully', 'success');
            window.loadRenewalRequests();
        },
        error: function(e) {
            window.showRenewalToast(e.responseJSON?.message || 'Error approving renewal', 'error');
        }
    });
};

window.submitReject = function() {
    const note = document.getElementById('rejectNote').value;
    if (!note.trim()) {
        window.showRenewalToast('Please enter rejection reason', 'warning');
        return;
    }
    $.ajax({
        url: `/admin/renewal/requests/${currentRenewalId}/reject`,
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': $('meta[name="Csrf-token"]').attr('content') },
        data: JSON.stringify({ admin_note: note }),
        contentType: 'application/json',
        success: function(r) {
            bootstrap.Modal.getInstance(document.getElementById('rejectRenewalModal')).hide();
            window.showRenewalToast(r.message || 'Renewal rejected successfully', 'success');
            window.loadRenewalRequests();
        },
        error: function(e) {
            window.showRenewalToast(e.responseJSON?.message || 'Error rejecting renewal', 'error');
        }
    });
};
</script>
</div>
