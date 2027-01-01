{{-- Academic qualifications and supporting documents, the same ground the New
     Student online admission form covers in its "Academic Qualification" and
     "Documents & Reference" steps.

     Every row is optional: a fellowship applicant is a working professional and
     fills in only what applies. A row with nothing in it is not stored.
     $fellow (object or null), $paper (printed-form headings). --}}
@php
    $paper = !empty($paper);
    $bar = fn ($t) => $paper
        ? '<h2 class="paper-bar">' . $t . '</h2>'
        : '<h3 class="h6 fw-bold mt-4 mb-3">' . $t . '</h3>';
    $saved = !empty($fellow->academics) ? (json_decode($fellow->academics, true) ?: []) : [];
    $a = fn ($k, $f, $d = '') => old("academics.$k.$f", $saved[$k][$f] ?? $d);
    $F = \App\Support\Fellowship::class;
    $thisYear = (int) date('Y');
@endphp

{!! $bar('Academic Qualification') !!}
<p class="small text-muted mb-2">Fill in the rows that apply to you and leave the rest empty. Marks must match your original mark sheets. Each certificate: PDF, JPG or PNG, up to 2&nbsp;MB.</p>

@foreach($F::QUALIFICATIONS as $key => $label)
    <fieldset class="border rounded-2 p-3 mb-3">
        <legend class="float-none w-auto px-2 fw-bold" style="font-size:.86rem;color:{{ brand('primary', '#7a0202') }};">{{ $label }}</legend>
        <div class="row g-2">
            <div class="col-md-4">
                <label for="aq-{{ $key }}-degree" class="form-label">Degree / examination</label>
                <input id="aq-{{ $key }}-degree" name="academics[{{ $key }}][degree]" class="form-control" maxlength="200" value="{{ $a($key, 'degree') }}">
            </div>
            <div class="col-md-4">
                <label for="aq-{{ $key }}-institution" class="form-label">School / college / institution</label>
                <input id="aq-{{ $key }}-institution" name="academics[{{ $key }}][institution]" class="form-control" maxlength="200" value="{{ $a($key, 'institution') }}">
            </div>
            <div class="col-md-4">
                <label for="aq-{{ $key }}-board" class="form-label">Board / university / council</label>
                <input id="aq-{{ $key }}-board" name="academics[{{ $key }}][board]" class="form-control" maxlength="200" value="{{ $a($key, 'board') }}">
            </div>
            <div class="col-md-2 col-4">
                <label for="aq-{{ $key }}-year" class="form-label">Year of passing</label>
                <input id="aq-{{ $key }}-year" name="academics[{{ $key }}][year]" class="form-control" inputmode="numeric" maxlength="4" min="1950" max="{{ $thisYear }}" value="{{ $a($key, 'year') }}">
            </div>
            <div class="col-md-2 col-4">
                <label for="aq-{{ $key }}-got" class="form-label">Marks obtained</label>
                <input id="aq-{{ $key }}-got" name="academics[{{ $key }}][marks_obtained]" class="form-control aq-got" type="number" step="0.01" min="0" value="{{ $a($key, 'marks_obtained') }}">
            </div>
            <div class="col-md-2 col-4">
                <label for="aq-{{ $key }}-tot" class="form-label">Out of</label>
                <input id="aq-{{ $key }}-tot" name="academics[{{ $key }}][marks_total]" class="form-control aq-tot" type="number" step="0.01" min="1" value="{{ $a($key, 'marks_total') }}">
            </div>
            <div class="col-md-2 col-6">
                <label for="aq-{{ $key }}-pct" class="form-label">Percentage</label>
                <input id="aq-{{ $key }}-pct" class="form-control aq-pct" value="{{ $a($key, 'percentage') }}" readonly tabindex="-1">
            </div>
            <div class="col-md-4 col-6">
                <label for="aq-{{ $key }}-doc" class="form-label">Mark sheet / certificate</label>
                <input id="aq-{{ $key }}-doc" type="file" name="academics[{{ $key }}][document]" class="form-control" accept="application/pdf,image/jpeg,image/png">
                @if(!empty($saved[$key]['document']))
                    <div class="form-text"><a href="{{ asset('storage/' . $saved[$key]['document']) }}" target="_blank" rel="noopener">Document on file</a> — leave empty to keep it.</div>
                @endif
            </div>
        </div>
    </fieldset>
@endforeach

{!! $bar('Documents &amp; Reference') !!}
<div class="row g-3">
    <div class="col-md-4">
        <label for="fw-reg-no" class="form-label">Professional registration no. (if any)</label>
        <input id="fw-reg-no" name="registration_no" class="form-control" maxlength="80" value="{{ old('registration_no', $fellow->registration_no ?? '') }}" placeholder="e.g. medical / nursing council number">
    </div>
    <div class="col-md-4">
        <label for="fw-reg-council" class="form-label">Registering council / board</label>
        <input id="fw-reg-council" name="registration_council" class="form-control" maxlength="150" value="{{ old('registration_council', $fellow->registration_council ?? '') }}">
    </div>
    <div class="col-md-4">
        <label for="fw-prof-doc" class="form-label">Registration certificate (if any)</label>
        <input id="fw-prof-doc" type="file" name="professional_document" class="form-control" accept="application/pdf,image/jpeg,image/png">
        <div class="form-text">PDF/JPG/PNG, up to 2 MB.</div>
    </div>
    <div class="col-md-4">
        <label for="fw-exp-doc" class="form-label">Experience certificate (if any)</label>
        <input id="fw-exp-doc" type="file" name="experience_document" class="form-control" accept="application/pdf,image/jpeg,image/png">
        <div class="form-text">PDF/JPG/PNG, up to 2 MB.</div>
    </div>
    <div class="col-md-4">
        <label for="fw-ref-through" class="form-label">Reference through (if any)</label>
        <input id="fw-ref-through" name="reference_through" class="form-control" maxlength="150" value="{{ old('reference_through', $fellow->reference_through ?? '') }}">
    </div>
    <div class="col-md-4">
        <label for="fw-ref-contact" class="form-label">Reference contact no.</label>
        <input id="fw-ref-contact" type="tel" name="reference_contact" class="form-control" maxlength="15" inputmode="tel" value="{{ old('reference_contact', $fellow->reference_contact ?? '') }}">
    </div>
</div>

<script>
    (function () {
        // Percentage is worked out from the marks, never typed, so the number on
        // the form is the same one the server stores.
        document.querySelectorAll('fieldset .aq-got, fieldset .aq-tot').forEach(function (el) {
            el.addEventListener('input', function () {
                var row = el.closest('.row');
                if (!row) return;
                var got = parseFloat((row.querySelector('.aq-got') || {}).value);
                var tot = parseFloat((row.querySelector('.aq-tot') || {}).value);
                var pct = row.querySelector('.aq-pct');
                if (pct) pct.value = (isFinite(got) && isFinite(tot) && tot > 0) ? (got / tot * 100).toFixed(2) : '';
            });
        });
    })();
</script>
