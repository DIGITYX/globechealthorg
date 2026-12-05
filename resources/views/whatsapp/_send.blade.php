{{-- One-click WhatsApp with a ready message. Needs $kind ('lead'|'student'), $templates, and $lead (id) or $source + $enrollment. --}}
@if($templates->isNotEmpty())
<form method="POST" action="{{ route('wa-send') }}" target="_blank" class="d-flex gap-1 align-items-center wa-send-form">
    @csrf
    <input type="hidden" name="kind" value="{{ $kind }}">
    @if($kind === 'lead')<input type="hidden" name="lead" value="{{ $lead }}">@else<input type="hidden" name="source" value="{{ $source }}"><input type="hidden" name="enrollment" value="{{ $enrollment }}">@endif
    <select name="template" class="form-select form-select-sm" style="max-width:230px" aria-label="WhatsApp message">
        @foreach($templates as $t)<option value="{{ $t->id }}">{{ $t->title }}</option>@endforeach
    </select>
    <button class="btn btn-sm btn-success text-nowrap" type="submit"><i class="bi bi-whatsapp me-1"></i>WhatsApp</button>
</form>
@endif
