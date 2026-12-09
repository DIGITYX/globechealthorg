@php
    $S = \App\Http\Controllers\FellowshipController::STATUSES;
    $badge = ['pending' => 'text-bg-warning', 'active' => 'text-bg-success', 'rejected' => 'text-bg-secondary', 'revoked' => 'text-bg-danger'];
    $issued = \App\Support\Fellowship::issued($fellow);
@endphp
<x-panel-page :title="'Fellowship — ' . $fellow->name" :back="route('admindashboard')" back-label="Admin panel">
    <div class="d-flex flex-wrap gap-2 align-items-center mb-3">
        <a href="{{ route('fellowship-index', $fellow->status === 'pending' ? ['status' => 'pending'] : []) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left" aria-hidden="true"></i> Fellowship list</a>
        <a href="{{ route('fellowship-edit', $fellow->id) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil me-1" aria-hidden="true"></i>Edit</a>
        <span class="ms-auto small">
            @if($issued)Fellowship ID <strong>{{ $fellow->fellow_no }}</strong> · Certificate No. <strong>{{ $fellow->certificate_no }}</strong> ·@endif
            <span class="badge {{ $badge[$fellow->status] ?? 'text-bg-light' }}">{{ $S[$fellow->status] ?? $fellow->status }}</span>
        </span>
    </div>

    @if($fellow->status === 'revoked')
        <div class="alert alert-danger"><strong>Revoked.</strong> {{ $fellow->revoked_reason }} — the QR code shows this fellowship as revoked.</div>
    @elseif($fellow->status === 'rejected')
        <div class="alert alert-secondary d-flex flex-wrap align-items-center gap-2"><div><strong>Rejected.</strong> {{ $fellow->reject_reason }}</div>
            <form method="POST" action="{{ route('fellowship-reopen', $fellow->id) }}" class="ms-auto">@csrf<button class="btn btn-sm btn-outline-secondary" type="submit">Move back to pending</button></form>
        </div>
    @endif

    @if(!$issued)
        <div class="row g-3">
            <div class="col-lg-8">
                <div class="pp-card h-100">
                    <h2>Application</h2>
                    @include('fellowship._details', ['showPayment' => true])
                </div>
            </div>
            <div class="col-lg-4">
                @if($fellow->status === 'pending')
                    <div class="pp-card mb-3">
                        <h2>Approve</h2>
                        @if($fellow->source === 'centre')
                            <p class="small mb-2">The centre's wallet is charged <strong>₹{{ number_format((float) $centreFee, 2) }}</strong> (wallet balance ₹{{ number_format((float) $wallet, 2) }}).</p>
                            @if($centreFee > $wallet)<div class="alert alert-warning small py-2">The wallet is short. Ask the centre to top up first.</div>@endif
                        @elseif($fellow->source === 'online')
                            <p class="small mb-2">Check the payment proof first. Fee ₹{{ number_format((float) $fellow->fee_amount, 2) }}.</p>
                        @endif
                        <p class="small text-muted">Approval gives the Fellowship ID, certificate number, membership number and QR link. Date of conferment: {{ $fellow->conferred_on ? \Illuminate\Support\Carbon::parse($fellow->conferred_on)->format('d M Y') : 'today' }} (change it with Edit first if needed).</p>
                        <form method="POST" action="{{ route('fellowship-approve', $fellow->id) }}" onsubmit="return confirm('Approve this fellowship?')">
                            @csrf
                            <button type="submit" class="btn btn-success w-100"><i class="bi bi-check2-circle me-1" aria-hidden="true"></i>Approve</button>
                        </form>
                    </div>
                    <div class="pp-card">
                        <h2>Reject</h2>
                        <form method="POST" action="{{ route('fellowship-reject', $fellow->id) }}" onsubmit="return confirm('Reject this application?')">
                            @csrf
                            <label for="fw-rj" class="form-label small">Reason (the applicant / centre sees it)</label>
                            <input id="fw-rj" name="reason" class="form-control form-control-sm mb-2" required maxlength="255">
                            <button type="submit" class="btn btn-sm btn-outline-danger">Reject</button>
                        </form>
                    </div>
                @endif
            </div>
        </div>
    @else
        @component('fellowship._documents', ['fellow' => $fellow, 'certUrl' => route('fellowship-certificate', $fellow->id), 'cardUrl' => route('fellowship-id-card', $fellow->id)])
            <div class="pp-card mb-3">
                <h2>Application</h2>
                <details><summary class="small">Show application details</summary><div class="mt-2">@include('fellowship._details', ['showPayment' => true])</div></details>
            </div>
            <div class="pp-card">
                <h2>{{ $fellow->status === 'active' ? 'Revoke fellowship' : 'Restore fellowship' }}</h2>
                <form method="POST" action="{{ route('fellowship-status', $fellow->id) }}" onsubmit="return confirm('{{ $fellow->status === 'active' ? 'Revoke this fellowship? The QR code will show it as revoked.' : 'Restore this fellowship?' }}')">
                    @csrf
                    @if($fellow->status === 'active')
                        <label for="fw-reason" class="form-label small">Reason</label>
                        <input id="fw-reason" name="reason" class="form-control form-control-sm mb-2" required maxlength="255">
                        <button type="submit" class="btn btn-sm btn-outline-danger">Revoke</button>
                    @else
                        <button type="submit" class="btn btn-sm btn-outline-success">Restore</button>
                    @endif
                </form>
            </div>
        @endcomponent
    @endif
</x-panel-page>
