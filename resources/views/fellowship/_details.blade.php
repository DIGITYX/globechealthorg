{{-- Application details (admin and centre). $fellow; $showPayment shows payment and document links (staff only). --}}
@php
    $dd = fn ($v) => $v ? \Illuminate\Support\Carbon::parse($v)->format('d M Y') : '—';
    $modes = ['qr' => 'QR / UPI', 'bank_transfer' => 'Bank transfer', 'wallet' => 'Centre wallet', 'none' => 'No fee (admin entry)'];
@endphp
<div class="d-flex gap-3 align-items-start flex-wrap">
    @if($fellow->photo)<img src="{{ asset('storage/' . $fellow->photo) }}" alt="Photograph of {{ $fellow->name }}" width="96" height="118" class="rounded border" style="object-fit:cover">@endif
    <dl class="row mb-0 small flex-grow-1" style="min-width:260px">
        <dt class="col-sm-4">Application no.</dt><dd class="col-sm-8">{{ $fellow->application_no ?: '—' }}</dd>
        <dt class="col-sm-4">Came from</dt><dd class="col-sm-8">{{ \App\Support\Fellowship::SOURCES[$fellow->source] ?? $fellow->source }}@if($fellow->institute_name) — {{ $fellow->institute_name }}@endif</dd>
        <dt class="col-sm-4">Applied on</dt><dd class="col-sm-8">{{ $dd($fellow->created_at) }}</dd>
        <dt class="col-sm-4">Name</dt><dd class="col-sm-8 fw-semibold">{{ $fellow->name }}</dd>
        @if(($fellow->father_name ?? null) || ($fellow->mother_name ?? null))
            <dt class="col-sm-4">Father / Mother</dt><dd class="col-sm-8">{{ $fellow->father_name ?: '—' }} / {{ $fellow->mother_name ?: '—' }}</dd>
        @endif
        <dt class="col-sm-4">Gender / Date of birth</dt><dd class="col-sm-8">{{ ucfirst((string) $fellow->gender) ?: '—' }} / {{ $dd($fellow->dob) }}</dd>
        @if(($fellow->marital_status ?? null) || ($fellow->caste ?? null) || ($fellow->religion ?? null))
            <dt class="col-sm-4">Marital / Community / Religion</dt><dd class="col-sm-8">{{ $fellow->marital_status ?: '—' }} / {{ \App\Support\Fellowship::CASTES[$fellow->caste ?? ''] ?? ($fellow->caste ?: '—') }} / {{ $fellow->religion ?: '—' }}</dd>
        @endif
        @if(($fellow->nationality ?? null) || ($fellow->blood_group ?? null) || ($fellow->physically_challenged ?? null))
            <dt class="col-sm-4">Nationality / Blood group</dt><dd class="col-sm-8">{{ \App\Support\Fellowship::NATIONALITIES[$fellow->nationality ?? ''] ?? ($fellow->nationality ?: '—') }} / {{ $fellow->blood_group ?: '—' }}@if(($fellow->physically_challenged ?? '') === 'YES') · Physically challenged @endif</dd>
        @endif
        @if($fellow->aadhaar_last4 ?? null)<dt class="col-sm-4">Aadhaar</dt><dd class="col-sm-8">XXXX XXXX {{ $fellow->aadhaar_last4 }}</dd>@endif
        <dt class="col-sm-4">Mobile / Email</dt><dd class="col-sm-8">{{ $fellow->mobile ?: '—' }}@if($fellow->whatsapp ?? null) (WhatsApp {{ $fellow->whatsapp }})@endif / {{ $fellow->email ?: '—' }}</dd>
        @if($fellow->address)<dt class="col-sm-4">Address</dt><dd class="col-sm-8">{{ $fellow->address }}</dd>@endif
        <dt class="col-sm-4">Fellowship course</dt><dd class="col-sm-8">{{ $fellow->fellowship_course ?: '—' }}</dd>
        <dt class="col-sm-4">In the field of</dt><dd class="col-sm-8">{{ $fellow->field }}</dd>
        <dt class="col-sm-4">Designation</dt><dd class="col-sm-8">{{ $fellow->designation ?: '—' }}</dd>
        <dt class="col-sm-4">Qualification</dt><dd class="col-sm-8">{{ $fellow->qualification ?: '—' }}</dd>
        <dt class="col-sm-4">Organisation</dt><dd class="col-sm-8">{{ $fellow->organisation ?: '—' }}@if($fellow->experience_years !== null) · {{ $fellow->experience_years }} years' experience @endif</dd>
        @if(!empty($showPayment))
            <dt class="col-sm-4">Fee</dt><dd class="col-sm-8">{{ $fellow->fee_amount !== null ? '₹' . number_format((float) $fellow->fee_amount, 2) : '—' }}@if($fellow->payment_mode) · {{ $modes[$fellow->payment_mode] ?? $fellow->payment_mode }}@endif</dd>
            @if($fellow->payment_ref || $fellow->payment_date)<dt class="col-sm-4">Payment</dt><dd class="col-sm-8">@if($fellow->payment_ref)UTR / Txn: <strong>{{ $fellow->payment_ref }}</strong> · @endif{{ $dd($fellow->payment_date) }}@if($fellow->payment_bank) · {{ $fellow->payment_bank }}@endif</dd>@endif
            @if($fellow->payment_proof)<dt class="col-sm-4">Payment proof</dt><dd class="col-sm-8"><a href="{{ asset('storage/' . $fellow->payment_proof) }}" target="_blank" rel="noopener">Open screenshot / receipt</a></dd>@endif
            @if($fellow->cv_document)<dt class="col-sm-4">CV / document</dt><dd class="col-sm-8"><a href="{{ asset('storage/' . $fellow->cv_document) }}" target="_blank" rel="noopener">Open document</a></dd>@endif
            @if($fellow->aadhaar_doc ?? null)<dt class="col-sm-4">Aadhaar copy</dt><dd class="col-sm-8"><a href="{{ asset('storage/' . $fellow->aadhaar_doc) }}" target="_blank" rel="noopener">Open Aadhaar copy</a></dd>@endif
            @if($fellow->signature ?? null)<dt class="col-sm-4">Signature</dt><dd class="col-sm-8"><img src="{{ asset('storage/' . $fellow->signature) }}" alt="Signature of {{ $fellow->name }}" height="38" class="border rounded bg-white p-1"></dd>@endif
        @endif
    </dl>
</div>
