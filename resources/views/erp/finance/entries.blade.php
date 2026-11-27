<x-panel-page :title="$dir === 'out' ? 'ERP — Expenses' : 'ERP — Other income'" :back="route('erp-fees')" back-label="Fees & Accounts">
    @php($inr = fn ($v) => \App\Services\FeeService::inr($v))
    <div class="d-flex flex-wrap gap-2 mb-3">
        <a class="btn btn-sm {{ $dir === 'out' ? 'btn-brand' : 'btn-outline-secondary' }}" href="{{ route('erp-entries', request()->except('dir')) }}"><i class="bi bi-arrow-up-right-circle me-1"></i>Expenses</a>
        <a class="btn btn-sm {{ $dir === 'in' ? 'btn-brand' : 'btn-outline-secondary' }}" href="{{ route('erp-entries', ['dir' => 'in'] + request()->except('dir')) }}"><i class="bi bi-arrow-down-left-circle me-1"></i>Other income</a>
        <a class="btn btn-sm btn-outline-secondary ms-auto" href="{{ route('erp-report', request()->only(['period', 'from', 'to'])) }}"><i class="bi bi-graph-up me-1"></i>Income &amp; expense report</a>
    </div>
    <div class="row g-3">
        <div class="col-lg-5">
            <div class="pp-card">
                <h2>{{ $dir === 'out' ? 'Add an expense' : 'Add other income' }}</h2>
                <form method="POST" action="{{ route('erp-entry-store') }}" enctype="multipart/form-data" class="row g-2">
                    @csrf
                    <input type="hidden" name="direction" value="{{ $dir }}">
                    <div class="col-6"><label class="form-label small" for="ed">Date</label><input type="date" class="form-control form-control-sm" id="ed" name="entry_date" value="{{ old('entry_date', $today) }}" max="{{ $today }}" required></div>
                    <div class="col-6"><label class="form-label small" for="ea">Amount (₹)</label><input type="number" step="0.01" min="1" class="form-control form-control-sm" id="ea" name="amount" value="{{ old('amount') }}" required></div>
                    <div class="col-12"><label class="form-label small" for="ec">Category</label><select class="form-select form-select-sm" id="ec" name="erp_finance_category_id" required>@foreach($cats as $c)<option value="{{ $c->id }}" {{ (int) old('erp_finance_category_id') === (int) $c->id ? 'selected' : '' }}>{{ $c->name }}</option>@endforeach</select></div>
                    <div class="col-12"><label class="form-label small" for="ep">{{ $dir === 'out' ? 'Paid to' : 'Received from' }}</label><input class="form-control form-control-sm" id="ep" name="party" value="{{ old('party') }}" maxlength="250"></div>
                    <div class="col-6"><label class="form-label small" for="em">Mode</label><select class="form-select form-select-sm" id="em" name="mode">@foreach($modes as $k => $v)<option value="{{ $k }}" {{ old('mode') === $k ? 'selected' : '' }}>{{ $v }}</option>@endforeach</select></div>
                    <div class="col-6"><label class="form-label small" for="er">Reference</label><input class="form-control form-control-sm" id="er" name="reference" value="{{ old('reference') }}" maxlength="120" placeholder="Bill / UTR / cheque no."></div>
                    <div class="col-12"><label class="form-label small" for="en">Note</label><input class="form-control form-control-sm" id="en" name="note" value="{{ old('note') }}" maxlength="500"></div>
                    <div class="col-12"><label class="form-label small" for="eb">Bill or voucher (PDF or photo, max 5 MB)</label><input type="file" class="form-control form-control-sm" id="eb" name="bill" accept=".pdf,.jpg,.jpeg,.png"></div>
                    <div class="col-12"><button class="btn btn-sm btn-brand" type="submit">Save</button></div>
                </form>
                <details class="mt-3"><summary class="small text-muted">New category</summary>
                    <form method="POST" action="{{ route('erp-category-store') }}" class="d-flex gap-2 mt-2">@csrf<input type="hidden" name="direction" value="{{ $dir }}"><label class="visually-hidden" for="nc">Category name</label><input class="form-control form-control-sm" id="nc" name="name" required minlength="2" maxlength="80"><button class="btn btn-sm btn-outline-secondary" type="submit">Add</button></form>
                </details>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="pp-card">
                <form method="GET" action="{{ route('erp-entries') }}" class="row g-2 align-items-end mb-2">
                    <input type="hidden" name="dir" value="{{ $dir }}">
                    @include('erp.finance._period')
                </form>
                @php($valid = $entries->whereNull('voided_at'))
                <h2 class="mb-2">{{ $label }} · {{ $inr($valid->sum('amount')) }} <small class="text-muted fw-normal">({{ $valid->count() }} entries)</small></h2>
                @if($entries->isEmpty())
                    <p class="text-muted mb-0">Nothing in this period.</p>
                @else
                <div class="list-group">
                    @foreach($entries as $e)
                        <div class="list-group-item {{ $e->voided_at ? 'text-muted' : '' }}">
                            <div class="d-flex flex-wrap gap-2 justify-content-between">
                                <span class="{{ $e->voided_at ? 'text-decoration-line-through' : '' }}"><strong>{{ $inr($e->amount) }}</strong> · {{ $e->category }}@if($e->party) · {{ $e->party }}@endif</span>
                                <small>{{ \Illuminate\Support\Carbon::parse($e->entry_date)->format('d M Y') }} · {{ $modes[$e->mode] ?? $e->mode }}</small>
                            </div>
                            <div class="small">@if($e->reference){{ $e->reference }} @endif @if($e->note)<span class="text-muted">{{ $e->note }}</span>@endif @if($e->bill_path)<a href="{{ route('erp-entry-bill', $e->id) }}" target="_blank" rel="noopener"><i class="bi bi-paperclip"></i> bill</a>@endif</div>
                            @if($e->voided_at)<div class="small text-danger">Void: {{ $e->void_reason }}</div>@else
                            <details class="small"><summary class="text-danger">Void</summary><form method="POST" action="{{ route('erp-entry-void', $e->id) }}" class="d-flex gap-1 mt-1">@csrf<input class="form-control form-control-sm" name="reason" required minlength="5" maxlength="250" placeholder="Reason" aria-label="Reason to void"><button class="btn btn-sm btn-outline-danger" type="submit">Void entry</button></form></details>@endif
                        </div>
                    @endforeach
                </div>
                @endif
            </div>
        </div>
    </div>
</x-panel-page>
