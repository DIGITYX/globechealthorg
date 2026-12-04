<x-panel-page title="Asset {{ $a->code }}" :back="route('erp-assets')" back-label="Asset register">
    @php($inr = fn ($v) => '₹' . number_format((float) $v, 2))
    @php($d = fn ($v) => $v ? \Illuminate\Support\Carbon::parse($v)->format('d M Y') : '—')
    <div class="row g-3 mt-1">
        <div class="col-lg-8">
            <div class="pp-card mb-3">
                <div class="d-flex flex-wrap gap-2 align-items-start">
                    <div class="me-auto"><h2 class="mb-1">{{ $a->name }}@if($a->quantity > 1) × {{ $a->quantity }}@endif</h2>
                        <div class="small text-muted">{{ $a->code }} · {{ $a->category }} · {{ $conditions[$a->condition] ?? $a->condition }} condition</div></div>
                    <span class="badge fs-6 {{ $a->status === 'disposed' ? 'text-bg-secondary' : ($a->status === 'dispose_requested' ? 'text-bg-danger' : 'text-bg-light border') }}">{{ $statuses[$a->status] ?? $a->status }}</span>
                    <a class="btn btn-sm btn-outline-secondary" href="{{ route('erp-asset-labels', ['ids' => $a->id]) }}" target="_blank" rel="noopener"><i class="bi bi-qr-code me-1"></i>QR label</a>
                </div>
                <div class="row small mt-2">
                    <div class="col-sm-6">Location: <strong>{{ $a->location ?: '—' }}</strong><br>Custodian: <strong>{{ $a->custodian ?: '—' }}</strong><br>Serial no.: {{ $a->serial_no ?: '—' }}<br>Brand / model: {{ $a->brand_model ?: '—' }}</div>
                    <div class="col-sm-6">Bought: {{ $d($a->purchase_date) }}@if($a->vendor) from {{ $a->vendor }}@endif<br>Cost: {{ $a->cost !== null ? $inr($a->cost) : '—' }} · Book value: <strong>{{ $book !== null ? $inr($book) : '—' }}</strong> <span class="text-muted">({{ $a->life_years }}-year life)</span><br>
                        Warranty until: {{ $d($a->warranty_until) }} · Next service: {{ $d($a->next_service_on) }}<br>Repairs &amp; service spent: {{ $inr($repairCost) }}
                        @if($a->bill_path)<br><a href="{{ route('erp-asset-bill', $a->id) }}" target="_blank" rel="noopener"><i class="bi bi-paperclip"></i> Bill</a>@endif</div>
                </div>
                @if($a->notes)<div class="small mt-2">{{ $a->notes }}</div>@endif
                @if($a->disposal_note)<div class="alert alert-warning py-2 small mt-2 mb-0">{{ $a->disposal_note }}</div>@endif
            </div>
            @if($a->status !== 'disposed')
            <div class="pp-card">
                <h2>Edit details</h2>
                <form method="POST" action="{{ route('erp-asset-update', $a->id) }}" enctype="multipart/form-data">
                    @csrf
                    @include('erp.office._asset-form')
                    <button class="btn btn-sm btn-brand mt-3" type="submit">Save changes</button>
                    <span class="small text-muted ms-2">Moves (location or custodian) are kept in the history.</span>
                </form>
            </div>
            @endif
        </div>
        <div class="col-lg-4">
            @if($a->status === 'dispose_requested' && $actor['type'] === 'admin')
                <div class="pp-card mb-3 border border-danger">
                    <h2>Disposal to approve</h2>
                    <form method="POST" action="{{ route('erp-asset-event', $a->id) }}">
                        @csrf
                        <label class="form-label small mb-0" for="dn">Note (sold for, scrapped, donated…)</label>
                        <input class="form-control form-control-sm mb-2" id="dn" name="note" maxlength="300">
                        <label class="form-label small mb-0" for="dc">Amount received (₹, optional)</label>
                        <input type="number" step="0.01" min="0" class="form-control form-control-sm mb-2" id="dc" name="cost">
                        <button class="btn btn-sm btn-danger" type="submit" name="type" value="dispose_approve" onclick="return confirm('Approve disposal? The asset stays in the records as disposed.');">Approve disposal</button>
                        <button class="btn btn-sm btn-outline-secondary" type="submit" name="type" value="dispose_reject" onclick="if(!document.getElementById('dn').value){alert('Write why in the note.');return false;}">Do not dispose</button>
                    </form>
                </div>
            @endif
            @if(!in_array($a->status, ['disposed', 'dispose_requested'], true))
                <div class="pp-card mb-3">
                    <h2>Repair or service</h2>
                    <form method="POST" action="{{ route('erp-asset-event', $a->id) }}" class="row g-2">
                        @csrf
                        <div class="col-6"><select class="form-select form-select-sm" name="type" aria-label="Kind"><option value="repair">Repair</option><option value="service">Service</option></select></div>
                        <div class="col-6"><input type="number" step="0.01" min="0" class="form-control form-control-sm" name="cost" placeholder="Cost ₹" aria-label="Cost"></div>
                        <div class="col-12"><input class="form-control form-control-sm" name="note" maxlength="300" placeholder="What was done, by whom" aria-label="Note"></div>
                        <div class="col-6"><label class="form-label small mb-0" for="nso">Next service</label><input type="date" class="form-control form-control-sm" id="nso" name="next_service_on"></div>
                        <div class="col-6"><label class="form-label small mb-0" for="ncd">Condition</label><select class="form-select form-select-sm" id="ncd" name="condition"><option value="">Same</option>@foreach($conditions as $k => $l)<option value="{{ $k }}">{{ $l }}</option>@endforeach</select></div>
                        <div class="col-12"><button class="btn btn-sm btn-brand" type="submit">Save</button></div>
                    </form>
                </div>
                <div class="pp-card mb-3">
                    <h2>Status</h2>
                    <form method="POST" action="{{ route('erp-asset-event', $a->id) }}" class="row g-2">
                        @csrf<input type="hidden" name="type" value="status">
                        <div class="col-6"><select class="form-select form-select-sm" name="status" aria-label="New status">@foreach(['in_use', 'in_store', 'repair'] as $k)<option value="{{ $k }}" @selected($a->status === $k)>{{ $statuses[$k] }}</option>@endforeach</select></div>
                        <div class="col-6"><button class="btn btn-sm btn-outline-secondary" type="submit">Change</button></div>
                        <div class="col-12"><input class="form-control form-control-sm" name="note" maxlength="300" placeholder="Note (optional)" aria-label="Note"></div>
                    </form>
                    <form method="POST" action="{{ route('erp-asset-event', $a->id) }}" class="mt-3 pt-2 border-top">
                        @csrf<input type="hidden" name="type" value="dispose_request">
                        <label class="form-label small mb-0" for="drq">Request disposal (the admin approves)</label>
                        <div class="d-flex gap-2"><input class="form-control form-control-sm" id="drq" name="note" maxlength="300" required placeholder="Why (broken beyond repair, old…)"><button class="btn btn-sm btn-outline-danger" type="submit">Request</button></div>
                    </form>
                </div>
            @endif
            <div class="pp-card">
                <h2>History</h2>
                @forelse($events as $e)
                    <div class="small border-top py-2"><strong>{{ ucfirst(str_replace('_', ' ', $e->type)) }}</strong>@if($e->cost !== null) · {{ $inr($e->cost) }}@endif<div>{{ $e->note }}</div>
                        <div class="text-muted">{{ \Illuminate\Support\Carbon::parse($e->created_at, 'UTC')->tz('Asia/Kolkata')->format('d M Y, h:i A') }} · {{ $e->actor_name }}</div></div>
                @empty
                    <p class="small text-muted mb-0">No history.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-panel-page>
