<!-- Institute Renewal Section -->
<div class="card fze main-font mb-4 shadow-sm">
    <div class="card-header" style="background-color: #ffcbc8;">
        <h5 class="mb-0 fw-bold fze text-capitalize" style="color: {{ brand('primary', '#7a0202') }};"><i class="bi bi-arrow-repeat me-2"></i>account renewal</h5>
    </div>
    <div class="card-body">
        <ul class="nav nav-pills mb-3" id="institutePills" role="tablist">
            <li class="nav-item">
                <button class="nav-link active main-font font-500 fze text-capitalize" id="renewal-req-tab" data-bs-toggle="pill" data-bs-target="#renewal-req-pane" role="tab">
                    <i class="bi bi-send me-1"></i> request renewal
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link main-font font-500 fze text-capitalize" id="renewal-hist-tab" data-bs-toggle="pill" data-bs-target="#renewal-hist-pane" role="tab">
                    <i class="bi bi-clock-history me-1"></i> history
                </button>
            </li>
        </ul>

        <div class="tab-content">
            <!-- Request Tab -->
            <div class="tab-pane fade show active" id="renewal-req-pane" role="tabpanel">
                <div id="renewalReqLoader" class="text-center mb-3">
                    <p class="fze main-font text-muted"><i class="bi bi-arrow-repeat me-1"></i> Loading...</p>
                </div>
                <div id="renewalReqContent" style="display:none;">
                    <div class="row mb-3">
                        <div class="col-md-6 mb-2">
                            <div class="card border-0 shadow-sm" style="background-color: #FFF9F9; border-left: 3px solid {{ brand('primary', '#7a0202') }} !important;">
                                <div class="card-body py-2">
                                    <small class="main-font font-500 text-muted text-capitalize"><i class="bi bi-calendar me-1"></i>current expiry</small><br>
                                    <span id="currentExpiry" class="fze fw-bold main-font" style="color: {{ brand('primary', '#7a0202') }};">--</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-2">
                            <div class="card border-0 shadow-sm" style="background-color: #FFF9F9; border-left: 3px solid #F59B29 !important;">
                                <div class="card-body py-2">
                                    <small class="main-font font-500 text-muted text-capitalize"><i class="bi bi-wallet2 me-1"></i>wallet balance</small><br>
                                    <span id="walletBal" class="fze fw-bold main-font" style="color: {{ brand('primary', '#7a0202') }};">--</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <form id="renewalForm" class="mb-3">
                        <div class="mb-3">
                            <label for="planSelect" class="form-label main-font font-500 fze text-capitalize">select plan</label>
                            <select class="form-control main-font fze shadow-none" id="planSelect" required>
                                <option value="">-- Choose Duration --</option>
                            </select>
                            <small class="text-muted d-block mt-1 main-font fze">Amount will be deducted from wallet after admin approval</small>
                        </div>
                        <button type="submit" class="btn web-btn-2 w-100 main-font font-500 fze text-capitalize">submit renewal request</button>
                    </form>
                </div>
            </div>

            <!-- History Tab -->
            <div class="tab-pane fade" id="renewal-hist-pane" role="tabpanel">
                <div id="renewalHistLoader" class="text-center">
                    <p class="fze main-font text-muted"><i class="bi bi-arrow-repeat me-1"></i> Loading...</p>
                </div>
                <div id="renewalHistContent"></div>
            </div>
        </div>
    </div>
</div>

<!-- Confirmation Modal -->
<div class="modal fade" id="renewalConfirmModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header" style="background-color: #ffcbc8;">
                <h5 class="modal-title main-font font-500 fze text-capitalize" style="color: {{ brand('primary', '#7a0202') }};">confirm renewal</h5>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body main-font">
                <p class="mb-2 fze"><strong>Duration:</strong> <span id="confirmDur"></span> years</p>
                <p class="mb-3 fze"><strong>Cost:</strong> ₹<span id="confirmCost"></span></p>
                <div class="card border-0 shadow-sm" style="background-color: #FFF9F9; border-left: 3px solid {{ brand('primary', '#7a0202') }} !important;">
                    <div class="card-body py-2">
                        <small class="main-font fze"><i class="bi bi-info-circle me-1" style="color: {{ brand('primary', '#7a0202') }};"></i>This will be deducted from your wallet after admin approval</small>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm main-font font-500 fze text-capitalize" style="background-color: #6c757d; color: white;" data-bs-dismiss="modal">cancel</button>
                <button type="button" class="btn btn-sm web-btn-2 main-font font-500 fze text-capitalize" onclick="window.submitRenewalReq()">confirm</button>
            </div>
        </div>
    </div>
</div>

<!-- Toast Notification -->
<div class="toast-container position-fixed bottom-0 end-0 p-3">
    <div id="instituteRenewalToast" class="toast shadow-sm" role="alert" aria-live="assertive" aria-atomic="true" style="background-color: #FFF9F9;">
        <div class="toast-header" id="instituteRenewalToastHeader" style="background-color: #ffcbc8;">
            <strong class="me-auto main-font fze text-capitalize" style="color: {{ brand('primary', '#7a0202') }};">notification</strong>
            <button type="button" class="btn-close shadow-none" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
        <div class="toast-body main-font fze" id="instituteRenewalToastBody"></div>
    </div>
</div>

<style>
.renewal-history-item {
    border-left: 3px solid {{ brand('primary', '#7a0202') }};
    padding: 0.75rem 1rem;
    margin-bottom: 0.75rem;
    border-radius: 4px;
    background-color: #FFF9F9;
    transition: box-shadow 0.2s ease;
}
.renewal-history-item:hover { box-shadow: 0 2px 8px rgba({{ brand_rgb('primary', '122,2,2') }},0.1); }
.renewal-history-item.approved { border-left-color: #28a745; background-color: #f0f8f5; }
.renewal-history-item.rejected { border-left-color: #dc3545; background-color: #fdf5f5; }
.renewal-history-item.pending  { border-left-color: #F59B29; background-color: #fffbf0; }
</style>

<script>
let selectedPlan = null;

window.showInstituteRenewalToast = function(message, type = 'info') {
    const toastEl     = document.getElementById('instituteRenewalToast');
    const toastHeader = document.getElementById('instituteRenewalToastHeader');
    const toastBody   = document.getElementById('instituteRenewalToastBody');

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

document.getElementById('renewal-req-tab').addEventListener('click', function() { window.loadRenewalInfo(); });
document.getElementById('renewal-hist-tab').addEventListener('click', function() { window.loadRenewalHist(); });
document.addEventListener('DOMContentLoaded', function() { window.loadRenewalInfo(); });

window.loadRenewalInfo = function() {
    const loader  = document.getElementById('renewalReqLoader');
    const content = document.getElementById('renewalReqContent');
    loader.style.display  = 'block';
    content.style.display = 'none';

    $.get('/institute/renewal/info', function(response) {            if (response.status === 200) {
            loader.style.display  = 'none';
            content.style.display = 'block';
            document.getElementById('currentExpiry').textContent = response.institute.current_expiry_date;
            document.getElementById('walletBal').textContent = '₹' + response.institute.wallet_balance.toFixed(2);

            const daysLeft = response.institute.renewal_days_remaining;
            const formEl = document.getElementById('renewalForm');
            const msgEl = document.getElementById('renewalRestrictionMsg');

            if (daysLeft !== null && daysLeft > 30) {
                // Too early — hide form, show message
                formEl.style.display = 'none';
                if (!msgEl) {
                    const msg = document.createElement('div');
                    msg.id = 'renewalRestrictionMsg';
                    msg.className = 'alert alert-info fze main-font';
                    msg.innerHTML = `<i class="bi bi-info-circle me-2"></i>Renewal requests are only allowed within <strong>30 days</strong> of expiry. You still have <strong>${daysLeft} days</strong> remaining. Please check back closer to your expiry date.`;
                    formEl.parentNode.insertBefore(msg, formEl);
                }
            } else if (daysLeft !== null && daysLeft < 0) {
                // Expired — still show form
                formEl.style.display = 'block';
                if (msgEl) msgEl.remove();
            } else {
                // Within 30-day window — show form
                formEl.style.display = 'block';
                if (msgEl) msgEl.remove();
            }

            const select = document.getElementById('planSelect');
            select.innerHTML = '<option value="">-- Choose Duration --</option>';
            response.plans.forEach(plan => {
                const opt = document.createElement('option');
                opt.value = plan.id;
                opt.textContent = `${plan.duration_years} Year(s) - ₹${parseFloat(plan.price).toFixed(2)}`;
                opt.dataset.years = plan.duration_years;
                opt.dataset.price = plan.price;
                select.appendChild(opt);
            });
        }
    });
};

window.loadRenewalHist = function() {
    const loader    = document.getElementById('renewalHistLoader');
    const container = document.getElementById('renewalHistContent');
    loader.style.display = 'block';
    container.innerHTML  = '';

    $.get('/institute/renewal/history', function(response) {
        if (response.status === 200) {
            loader.style.display = 'none';
            if (response.history.length === 0) {
                container.innerHTML = '<p class="text-muted main-font fze">No renewal requests found.</p>';
                return;
            }
            let html = '';
            response.history.forEach(req => {
                let h = `
                    <div class="renewal-history-item ${req.status} main-font">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <strong class="fze">${req.duration_years} Year(s)</strong>
                            <span class="badge bg-${req.status_class}">${req.status.toUpperCase()}</span>
                        </div>
                        <p class="mb-1 small text-muted">
                            <strong>Amount:</strong> ₹${parseFloat(req.amount).toFixed(2)} &nbsp;|&nbsp;
                            <strong>Requested:</strong> ${req.requested_at}
                        </p>`;
                if (req.status === 'approved' && req.new_expiry_date)
                    h += `<p class="mb-1 small text-muted"><strong>New Expiry:</strong> ${req.new_expiry_date}</p>`;
                if (req.admin_note)
                    h += `<p class="mb-0 small text-muted"><strong>Note:</strong> ${req.admin_note}</p>`;
                h += '</div>';
                html += h;
            });
            container.innerHTML = html;
        }
    });
};

document.getElementById('renewalForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const select = document.getElementById('planSelect');
    const opt    = select.options[select.selectedIndex];
    if (!opt || !opt.value) {
        window.showInstituteRenewalToast('Please select a plan', 'warning');
        return;
    }
    selectedPlan = { years: opt.dataset.years, price: opt.dataset.price };
    document.getElementById('confirmDur').textContent  = opt.dataset.years;
    document.getElementById('confirmCost').textContent = parseFloat(opt.dataset.price).toFixed(2);
    new bootstrap.Modal(document.getElementById('renewalConfirmModal')).show();
});

window.submitRenewalReq = function() {
    if (!selectedPlan) return;
    $.ajax({
        url: '/institute/renewal/request',
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': $('meta[name="Csrf-token"]').attr('content') },
        data: JSON.stringify({ duration_years: selectedPlan.years }),
        contentType: 'application/json',
        success: function(r) {
            bootstrap.Modal.getInstance(document.getElementById('renewalConfirmModal')).hide();
            window.showInstituteRenewalToast(r.message || 'Request submitted successfully', 'success');
            window.loadRenewalInfo();
            window.loadRenewalHist();
        },
        error: function(e) {
            window.showInstituteRenewalToast(e.responseJSON?.message || 'Error submitting request', 'error');
        }
    });
};
</script>
