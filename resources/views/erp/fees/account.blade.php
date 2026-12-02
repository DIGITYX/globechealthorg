<x-panel-page :title="'Fee account — ' . ($a->student_name ?: $a->enrollment_no)" :back="route('erp-students')" back-label="Students">
    @php
        $inr = fn ($v) => \App\Services\FeeService::inr($v);
        $badge = ['paid' => 'text-bg-success', 'part' => 'text-bg-warning', 'overdue' => 'text-bg-danger', 'due' => 'text-bg-light border'];
        $label = ['paid' => 'Paid', 'part' => 'Part paid', 'overdue' => 'Overdue', 'due' => 'Due'];
    @endphp
    @if(session('print_receipt'))<div class="alert alert-info"><a href="{{ route('erp-receipt', session('print_receipt')) }}" target="_blank" rel="noopener"><i class="bi bi-printer me-1"></i>Print the receipt</a></div>@endif
    <div class="pp-card mb-3">
        <div class="d-flex flex-wrap justify-content-between gap-3">
            <div class="small"><strong>{{ $a->enrollment_no }}</strong> · {{ $a->course_name ?: '—' }}@if($a->session) · {{ $a->session }}@endif · {{ $a->centre_name ?: 'Head office' }}<br>Start date {{ \Illuminate\Support\Carbon::parse($a->start_date)->format('d M Y') }}</div>
            <div class="d-flex flex-wrap gap-3 text-end">
                <div><div class="small text-muted">Charges</div><strong>{{ $inr($s['charges']) }}</strong></div>
                <div><div class="small text-muted">Discount</div><strong>{{ $inr($s['discount']) }}</strong></div>
                <div><div class="small text-muted">Paid</div><strong class="text-success">{{ $inr($s['paid']) }}</strong></div>
                <div><div class="small text-muted">Balance</div><strong class="{{ $s['balance'] > 0 ? 'text-danger' : 'text-success' }}" style="font-size:1.2rem">{{ $inr($s['balance']) }}</strong></div>
                @if($s['overdue'] > 0)<div><div class="small text-muted">Overdue</div><strong class="text-danger">{{ $inr($s['overdue']) }}</strong></div>@endif
            </div>
        </div>
    </div>
    <div class="row g-3">
        <div class="col-lg-7">
            <div class="pp-card mb-3">
                <h2>Dues</h2>
                <div class="table-responsive"><table class="table table-sm align-middle">
                    <thead><tr><th>Charge</th><th>Due date</th><th class="text-end">Amount</th><th class="text-end">Left</th><th>Status</th><th></th></tr></thead>
                    <tbody>
                    @forelse($s['dues'] as $d)
                        <tr>
                            <td>{{ $d->label }}</td>
                            <td><small>{{ \Illuminate\Support\Carbon::parse($d->due_date)->format('d M Y') }}</small></td>
                            <td class="text-end">{{ $inr($d->amount) }}</td>
                            <td class="text-end">{{ $d->left > 0 ? $inr($d->left) : '—' }}</td>
                            <td><span class="badge {{ $badge[$d->state] }}">{{ $label[$d->state] }}</span></td>
                            <td class="text-end"><form method="POST" action="{{ route('erp-due-delete', [$a->id, $d->id]) }}" onsubmit="return confirm('Remove this charge?');">@csrf<button class="btn btn-sm btn-link text-danger p-0" type="submit" aria-label="Remove charge"><i class="bi bi-x-circle"></i></button></form></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-muted">No charge yet. Add one below.</td></tr>
                    @endforelse
                    </tbody>
                </table></div>
                <details><summary class="small fw-semibold" style="color:{{ brand('primary', '#7a0202') }}"><i class="bi bi-plus-circle me-1"></i>Add a charge (exam fee, late fee…)</summary>
                    <form method="POST" action="{{ route('erp-due-store', $a->id) }}" class="row g-2 mt-1">@csrf
                        <div class="col-md-5"><input class="form-control form-control-sm" name="label" required maxlength="255" placeholder="Charge" aria-label="Charge"></div>
                        <div class="col-md-3"><input type="number" step="0.01" min="1" class="form-control form-control-sm" name="amount" required placeholder="₹" aria-label="Amount"></div>
                        <div class="col-md-2"><input type="date" class="form-control form-control-sm" name="due_date" value="{{ $today }}" required aria-label="Due date"></div>
                        <div class="col-md-2"><button class="btn btn-sm btn-outline-secondary w-100" type="submit">Add</button></div>
                    </form>
                </details>
                <details class="mt-2"><summary class="small fw-semibold" style="color:{{ brand('primary', '#7a0202') }}"><i class="bi bi-percent me-1"></i>Discount / concession</summary>
                    <form method="POST" action="{{ route('erp-account-update', $a->id) }}" class="row g-2 mt-1">@csrf
                        <div class="col-md-3"><input type="number" step="0.01" min="0" class="form-control form-control-sm" name="discount" value="{{ (float) $a->discount }}" aria-label="Discount amount"></div>
                        <div class="col-md-7"><input class="form-control form-control-sm" name="discount_note" value="{{ $a->discount_note }}" maxlength="255" placeholder="Reason (scholarship, sibling…)" aria-label="Discount reason"></div>
                        <div class="col-md-2"><button class="btn btn-sm btn-outline-secondary w-100" type="submit">Save</button></div>
                    </form>
                </details>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="pp-card mb-3">
                <h2>Record a payment</h2>
                @if($s['balance'] <= 0)
                    <p class="text-success mb-0"><i class="bi bi-check-circle-fill me-1"></i>Nothing is due.</p>
                @else
                <form method="POST" action="{{ route('erp-receipt-store', $a->id) }}" class="row g-2">
                    @csrf
                    <div class="col-6"><label class="form-label small" for="ra">Amount (₹)</label><input type="number" step="0.01" min="1" max="{{ $s['balance'] }}" class="form-control" id="ra" name="amount" value="{{ old('amount', $s['overdue'] > 0 ? $s['overdue'] : '') }}" required></div>
                    <div class="col-6"><label class="form-label small" for="rd">Date</label><input type="date" class="form-control" id="rd" name="paid_on" value="{{ old('paid_on', $today) }}" max="{{ $today }}" required></div>
                    <div class="col-6"><label class="form-label small" for="rm">Mode</label><select class="form-select" id="rm" name="mode">@foreach($modes as $k => $v)<option value="{{ $k }}" {{ old('mode') === $k ? 'selected' : '' }}>{{ $v }}</option>@endforeach</select></div>
                    <div class="col-6"><label class="form-label small" for="rr">Reference</label><input class="form-control" id="rr" name="reference" value="{{ old('reference') }}" maxlength="120" placeholder="UPI / UTR / cheque no."></div>
                    <div class="col-12"><label class="form-label small" for="rn">Note</label><input class="form-control" id="rn" name="note" value="{{ old('note') }}" maxlength="500"></div>
                    <div class="col-12"><button class="btn btn-brand w-100" type="submit"><i class="bi bi-receipt me-1"></i>Save &amp; make receipt</button></div>
                </form>
                @endif
            </div>
            <div class="pp-card">
                <h2>Receipts</h2>
                @forelse($s['receipts']->sortByDesc('id') as $r)
                    <div class="border-bottom py-2 small {{ $r->cancelled_at ? 'text-muted' : '' }}">
                        <div class="d-flex justify-content-between gap-2"><span class="{{ $r->cancelled_at ? 'text-decoration-line-through' : '' }}"><strong>{{ $inr($r->amount) }}</strong> · {{ $modes[$r->mode] ?? $r->mode }} · {{ \Illuminate\Support\Carbon::parse($r->paid_on)->format('d M Y') }}</span><a href="{{ route('erp-receipt', $r->id) }}" target="_blank" rel="noopener" aria-label="Print receipt {{ $r->receipt_no }}"><i class="bi bi-printer"></i></a></div>
                        <div>{{ $r->receipt_no }}@if($r->reference) · {{ $r->reference }}@endif</div>
                        @if($r->cancelled_at)<div class="text-danger">Cancelled: {{ $r->cancel_reason }}</div>@else
                        <details><summary class="text-danger">Cancel</summary><form method="POST" action="{{ route('erp-receipt-cancel', [$a->id, $r->id]) }}" class="d-flex gap-1 mt-1">@csrf<input class="form-control form-control-sm" name="reason" required minlength="5" maxlength="255" placeholder="Reason" aria-label="Reason to cancel"><button class="btn btn-sm btn-outline-danger" type="submit">Cancel receipt</button></form></details>@endif
                    </div>
                @empty
                    <p class="text-muted mb-0">No payment yet.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-panel-page>
