@php
    $editing = (bool) $fellow->id;
    $d = fn ($v) => $v ? \Illuminate\Support\Carbon::parse($v)->format('Y-m-d') : '';
    $issued = $editing && \App\Support\Fellowship::issued($fellow);
@endphp
<x-panel-page :title="$editing ? 'Fellowship — Edit ' . $fellow->name : 'Fellowship — Admin entry (add fellow)'" :back="route('admindashboard')" back-label="Admin panel">
    <div class="mb-3"><a href="{{ $editing ? route('fellowship-show', $fellow->id) : route('fellowship-index') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left" aria-hidden="true"></i> Back</a></div>
    <form method="POST" action="{{ $editing ? route('fellowship-update', $fellow->id) : route('fellowship-store') }}" enctype="multipart/form-data" class="pp-card">
        @csrf
        @if($issued)
            <p class="small text-muted">Fellowship ID <strong>{{ $fellow->fellow_no }}</strong> · Certificate No. <strong>{{ $fellow->certificate_no }}</strong> (numbers never change).</p>
        @elseif($editing)
            <p class="small text-muted">Application {{ $fellow->application_no }} ({{ \App\Support\Fellowship::SOURCES[$fellow->source] ?? $fellow->source }}). Numbers are given when it is approved.</p>
        @else
            <p class="small text-muted">Admin entry is approved at once (no fee): the Fellowship ID, certificate number and QR link are made when you save. Online and centre applications wait in <em>Pending</em>.</p>
        @endif

        @include('fellowship._fields', ['mobileOptional' => true, 'showDocs' => true])

        <h3 class="h6 fw-bold mt-4 mb-3">Certificate details</h3>
        <div class="row g-3">
            <div class="col-md-6">
                <label for="fw-type" class="form-label">Fellowship type <span class="text-danger">*</span></label>
                <input id="fw-type" name="fellowship_type" class="form-control" required maxlength="200" value="{{ old('fellowship_type', $fellow->fellowship_type) }}">
            </div>
            <div class="col-md-3">
                <label for="fw-conf" class="form-label">Date of conferment</label>
                <input id="fw-conf" type="date" name="conferred_on" class="form-control" value="{{ old('conferred_on', $d($fellow->conferred_on)) }}">
                <div class="form-text">Empty: the day it is approved.</div>
            </div>
            <div class="col-md-3">
                <label for="fw-place" class="form-label">Place of issue</label>
                <input id="fw-place" name="place_of_issue" class="form-control" maxlength="120" value="{{ old('place_of_issue', $fellow->place_of_issue) }}" placeholder="{{ \App\Support\Fellowship::settings()['place_of_issue'] }}">
            </div>
            <div class="col-md-3">
                <label for="fw-cvalid" class="form-label">Certificate valid upto <span class="text-danger">*</span></label>
                <input id="fw-cvalid" name="certificate_valid" class="form-control" required maxlength="60" value="{{ old('certificate_valid', $fellow->certificate_valid ?: 'Lifetime') }}">
            </div>
            <div class="col-md-3">
                <label for="fw-card" class="form-label">ID card valid upto</label>
                <input id="fw-card" type="date" name="card_valid_until" class="form-control" value="{{ old('card_valid_until', $d($fellow->card_valid_until)) }}">
                <div class="form-text">Empty: set from the settings at approval.</div>
            </div>
            @if($issued || !$editing)
            <div class="col-md-4">
                <label for="fw-mem" class="form-label">Membership No.</label>
                <input id="fw-mem" name="membership_no" class="form-control" maxlength="40" value="{{ old('membership_no', $fellow->membership_no) }}" placeholder="Made automatically if empty">
            </div>
            @endif
        </div>
        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn btn-brand"><i class="bi bi-check2 me-1" aria-hidden="true"></i>{{ $editing ? 'Save changes' : 'Add fellow' }}</button>
        </div>
    </form>
</x-panel-page>
