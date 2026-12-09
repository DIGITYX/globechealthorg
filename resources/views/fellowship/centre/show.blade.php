@php
    $S = \App\Http\Controllers\FellowshipController::STATUSES;
    $issued = \App\Support\Fellowship::issued($fellow);
@endphp
<x-panel-page :title="'Fellowship — ' . $fellow->name" :back="route('center-dashboard')" back-label="Centre dashboard">
    <div class="d-flex flex-wrap gap-2 align-items-center mb-3">
        <a href="{{ route('centre-fellowship-index') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left" aria-hidden="true"></i> Fellowship admissions</a>
        <span class="ms-auto small">Status: <strong>{{ $S[$fellow->status] ?? $fellow->status }}</strong>@if($issued) · Fellowship ID <strong>{{ $fellow->fellow_no }}</strong>@endif</span>
    </div>
    @if($fellow->status === 'pending')
        <div class="alert alert-warning">Waiting for the Council's approval. The fee (₹{{ number_format((float) $fellow->fee_amount, 2) }}) is taken from your wallet when it is approved.</div>
    @elseif($fellow->status === 'rejected')
        <div class="alert alert-secondary"><strong>Rejected.</strong> {{ $fellow->reject_reason }}</div>
    @elseif($fellow->status === 'revoked')
        <div class="alert alert-danger"><strong>Revoked by the Council.</strong> {{ $fellow->revoked_reason }}</div>
    @endif

    @if($issued)
        @component('fellowship._documents', ['fellow' => $fellow, 'certUrl' => route('centre-fellowship-certificate', $fellow->id), 'cardUrl' => route('centre-fellowship-id-card', $fellow->id)])
            <div class="pp-card"><h2>Application</h2><details><summary class="small">Show details</summary><div class="mt-2">@include('fellowship._details')</div></details></div>
        @endcomponent
    @else
        <div class="pp-card"><h2>Application</h2>@include('fellowship._details')</div>
    @endif
</x-panel-page>
