<div class="wallet-overview-view-data">
    <div class="card border-0 shadow w-100 mb-3">
        <div class="card-body">
            <h5 class="text-capitalize main-font fze fw-bold mb-0" style="color:{{ brand('primary', '#7a0202') }}">
                <i class="bi bi-wallet2 me-2"></i>institute wallet overview
            </h5>
        </div>
    </div>
    <div class="wallet-overview-table w-100 overflow-auto"></div>
</div>

<div class="wallet-pending-requests-view-data">
    <div class="card border-0 shadow w-100 mb-3">
        <div class="card-body">
            <h5 class="text-capitalize main-font fze fw-bold mb-0" style="color:{{ brand('primary', '#7a0202') }}">
                <i class="bi bi-hourglass-split me-2"></i>pending credit requests
            </h5>
        </div>
    </div>
    <div class="pending-requests-table w-100 overflow-auto"></div>
</div>

<div class="modal fade" id="walletTopupModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title main-font fze text-capitalize">direct top-up</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="wallet-topup-form">
                    @csrf
                    <div class="topup-result mb-2"></div>
                    <input type="hidden" name="institute_id" id="topup-institute-id">
                    <div class="mb-2">
                        <label class="form-label main-font fze text-capitalize">institute</label>
                        <input type="text" class="form-control main-font fze shadow-none" id="topup-institute-name" readonly>
                    </div>
                    <div class="mb-2">
                        <label for="topup-amount" class="form-label main-font fze text-capitalize">amount</label>
                        <input type="number" class="form-control main-font fze shadow-none" id="topup-amount" name="amount" min="1" max="9999999" step="0.01" required>
                    </div>
                    <div class="mb-3">
                        <label for="topup-note" class="form-label main-font fze text-capitalize">note</label>
                        <textarea class="form-control main-font fze shadow-none" id="topup-note" name="note" rows="2" maxlength="500" required></textarea>
                    </div>
                    <button type="submit" class="btn web-btn-2 w-100 fze">Submit Top-Up</button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="walletTransactionsModal" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title main-font fze text-capitalize">transaction history</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="wallet-transactions-table w-100 overflow-auto"></div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="approveRequestModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title main-font fze text-capitalize">approve credit request</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="approve-request-form">
                    @csrf
                    <div class="approve-result mb-2"></div>
                    <input type="hidden" id="approve-request-id">
                    <div class="mb-2">
                        <label class="form-label main-font fze text-capitalize">requested amount</label>
                        <input type="text" class="form-control main-font fze shadow-none" id="approve-requested-amount" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="approve-admin-note" class="form-label main-font fze text-capitalize">note (optional)</label>
                        <textarea class="form-control main-font fze shadow-none" id="approve-admin-note" name="admin_note" rows="2" maxlength="500"></textarea>
                    </div>
                    <button type="submit" class="btn btn-success w-100 fze">Approve</button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="rejectRequestModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title main-font fze text-capitalize">reject credit request</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="reject-request-form">
                    @csrf
                    <div class="reject-result mb-2"></div>
                    <input type="hidden" id="reject-request-id">
                    <div class="mb-3">
                        <label for="reject-admin-note" class="form-label main-font fze text-capitalize">reason for rejection</label>
                        <textarea class="form-control main-font fze shadow-none" id="reject-admin-note" name="admin_note" rows="3" maxlength="500" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-danger w-100 fze">Reject</button>
                </form>
            </div>
        </div>
    </div>
</div>
