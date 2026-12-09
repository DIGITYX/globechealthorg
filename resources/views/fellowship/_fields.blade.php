{{-- Applicant details: the same on the online, centre and admin forms.
     $fellow (object or null), $courses, optional $fees (course => fee), $feeNote. --}}
@php
    $v = fn ($k, $d = '') => old($k, $fellow->{$k} ?? $d);
    $dt = fn ($k) => old($k, !empty($fellow->{$k}) ? \Illuminate\Support\Carbon::parse($fellow->{$k})->format('Y-m-d') : '');
    $editing = !empty($fellow->id);
    $fees = $fees ?? null;
@endphp
<h3 class="h6 fw-bold mt-1 mb-3">Personal details</h3>
<div class="row g-3">
    <div class="col-md-6">
        <label for="fw-name" class="form-label">Full name as it should print <span class="text-danger">*</span></label>
        <input id="fw-name" name="name" class="form-control" required maxlength="150" value="{{ $v('name') }}" placeholder="Dr. Full Name" autocomplete="name">
        <div class="form-text">Include the title (Dr., Prof.) if it should appear on the certificate.</div>
    </div>
    <div class="col-md-3">
        <label for="fw-gender" class="form-label">Gender</label>
        <select id="fw-gender" name="gender" class="form-select">
            <option value="">— Select —</option>
            @foreach(['male' => 'Male', 'female' => 'Female', 'other' => 'Other'] as $gv => $gl)
                <option value="{{ $gv }}" @selected($v('gender') === $gv)>{{ $gl }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <label for="fw-dob" class="form-label">Date of birth</label>
        <input id="fw-dob" type="date" name="dob" class="form-control" value="{{ $dt('dob') }}" max="{{ now()->subYears(18)->format('Y-m-d') }}">
    </div>
    <div class="col-md-4">
        <label for="fw-mobile" class="form-label">Mobile @if(empty($mobileOptional))<span class="text-danger">*</span>@endif</label>
        <input id="fw-mobile" type="tel" name="mobile" class="form-control" maxlength="15" value="{{ $v('mobile') }}" @if(empty($mobileOptional)) required @endif autocomplete="tel" inputmode="tel">
    </div>
    <div class="col-md-4">
        <label for="fw-email" class="form-label">Email</label>
        <input id="fw-email" type="email" name="email" class="form-control" maxlength="150" value="{{ $v('email') }}" autocomplete="email">
    </div>
    <div class="col-md-4">
        <label for="fw-photo" class="form-label">Passport photo @unless($editing)<span class="text-danger">*</span>@endunless</label>
        <input id="fw-photo" type="file" name="photo" class="form-control" accept="image/jpeg,image/png,image/webp" @unless($editing) required @endunless>
        <div class="form-text">JPG/PNG/WEBP, up to 2 MB.@if($editing) Leave empty to keep the current photo.@endif</div>
        @if(!empty($fellow->photo))<img src="{{ asset('storage/' . $fellow->photo) }}" alt="Current photo" width="64" height="78" class="mt-2 rounded border" style="object-fit:cover">@endif
    </div>
    <div class="col-12">
        <label for="fw-address" class="form-label">Address</label>
        <textarea id="fw-address" name="address" class="form-control" rows="2" maxlength="500" autocomplete="street-address">{{ $v('address') }}</textarea>
    </div>
</div>

<h3 class="h6 fw-bold mt-4 mb-3">Fellowship &amp; professional details</h3>
<div class="row g-3">
    <div class="col-md-6">
        <label for="fw-course" class="form-label">Fellowship course <span class="text-danger">*</span></label>
        <select id="fw-course" name="fellowship_course" class="form-select" required>
            <option value="">— Select a fellowship —</option>
            @foreach($courses as $c)
                <option value="{{ $c }}" @selected($v('fellowship_course') === $c) @if($fees) data-fee="{{ number_format((float) ($fees[$c] ?? 0), 2, '.', '') }}" @endif>{{ $c }}</option>
            @endforeach
        </select>
        @if($fees)<div class="form-text" id="fw-fee-note" aria-live="polite">{{ $feeNote ?? 'Fee' }}: <strong id="fw-fee">—</strong></div>@endif
    </div>
    <div class="col-md-6">
        <label for="fw-field" class="form-label">“In the field of” (prints on the certificate) <span class="text-danger">*</span></label>
        <input id="fw-field" name="field" class="form-control" required maxlength="200" value="{{ $v('field') }}" placeholder="e.g. Clinical Cardiology">
    </div>
    <div class="col-md-6">
        <label for="fw-desig" class="form-label">Designation (prints on the ID card)</label>
        <input id="fw-desig" name="designation" class="form-control" maxlength="200" value="{{ $v('designation') }}" placeholder="e.g. Consultant Pathologist">
    </div>
    <div class="col-md-6">
        <label for="fw-qual" class="form-label">Highest qualification</label>
        <input id="fw-qual" name="qualification" class="form-control" maxlength="200" value="{{ $v('qualification') }}" placeholder="e.g. MBBS, MD (Pathology)">
    </div>
    <div class="col-md-6">
        <label for="fw-org" class="form-label">Present organisation / hospital</label>
        <input id="fw-org" name="organisation" class="form-control" maxlength="200" value="{{ $v('organisation') }}">
    </div>
    <div class="col-md-2">
        <label for="fw-exp" class="form-label">Experience (years)</label>
        <input id="fw-exp" type="number" min="0" max="70" name="experience_years" class="form-control" value="{{ $v('experience_years') }}">
    </div>
    <div class="col-md-4">
        <label for="fw-cv" class="form-label">CV / supporting document</label>
        <input id="fw-cv" type="file" name="cv_document" class="form-control" accept="application/pdf,image/jpeg,image/png">
        <div class="form-text">PDF/JPG/PNG, up to 4 MB.</div>
        @if(!empty($fellow->cv_document) && !empty($showDocs))<a href="{{ asset('storage/' . $fellow->cv_document) }}" target="_blank" rel="noopener" class="small">Current document</a>@endif
    </div>
</div>
<script>
    (function () {
        var c = document.getElementById('fw-course'), f = document.getElementById('fw-field'), fee = document.getElementById('fw-fee');
        if (!c) return;
        function sync() {
            var o = c.options[c.selectedIndex];
            if (fee) fee.textContent = o && o.getAttribute('data-fee') !== null ? '₹' + Number(o.getAttribute('data-fee')).toLocaleString('en-IN', { minimumFractionDigits: 2 }) : '—';
            if (f && f.value.trim() === '' && c.value) f.value = c.value.replace(/^\s*fellowship\s+(in|of)\s+/i, '').trim();
        }
        c.addEventListener('change', sync);
        if (fee) sync();
    })();
</script>
