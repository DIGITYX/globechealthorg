{{-- Applicant details: the same on the online, centre and admin forms, and the
     same set of details the New Student online admission form asks for.
     $fellow (object or null), $courses, optional $fees (course => fee), $feeNote.
     $strict marks the website form, where these details are required. --}}
@php
    $v = fn ($k, $d = '') => old($k, $fellow->{$k} ?? $d);
    $dt = fn ($k) => old($k, !empty($fellow->{$k}) ? \Illuminate\Support\Carbon::parse($fellow->{$k})->format('Y-m-d') : '');
    $editing = !empty($fellow->id);
    $fees = $fees ?? null;
    $strict = !empty($strict);
    $req = $strict ? '<span class="text-danger req">*</span>' : '';
    $F = \App\Support\Fellowship::class;
    // $paper: the public application form, which wears the same printed-form look
    // as Online Admission (see the paper-form-css component). The admin and centre forms
    // keep the plain panel headings.
    $paper = !empty($paper);
    $bar = fn ($t) => $paper
        ? '<h2 class="paper-bar">' . $t . '</h2>'
        : '<h3 class="h6 fw-bold mt-4 mb-3">' . $t . '</h3>';
@endphp
{!! $bar('Personal details') !!}
<div class="row g-3">
    <div class="col-md-6">
        <label for="fw-name" class="form-label">Full name as it should print <span class="text-danger req">*</span></label>
        <input id="fw-name" name="name" class="form-control" required maxlength="150" value="{{ $v('name') }}" placeholder="Dr. Full Name" autocomplete="name">
        <div class="form-text">Include the title (Dr., Prof.) if it should appear on the certificate.</div>
    </div>
    <div class="col-md-3">
        <label for="fw-father" class="form-label">Father's name {!! $req !!}</label>
        <input id="fw-father" name="father_name" class="form-control" maxlength="150" value="{{ $v('father_name') }}" @if($strict) required @endif>
    </div>
    <div class="col-md-3">
        <label for="fw-mother" class="form-label">Mother's name {!! $req !!}</label>
        <input id="fw-mother" name="mother_name" class="form-control" maxlength="150" value="{{ $v('mother_name') }}" @if($strict) required @endif>
    </div>
    <div class="col-md-3">
        <label for="fw-gender" class="form-label">Gender {!! $req !!}</label>
        <select id="fw-gender" name="gender" class="form-select" @if($strict) required @endif>
            <option value="">— Select —</option>
            @foreach(['male' => 'Male', 'female' => 'Female', 'other' => 'Other'] as $gv => $gl)
                <option value="{{ $gv }}" @selected($v('gender') === $gv)>{{ $gl }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <label for="fw-dob" class="form-label">Date of birth {!! $req !!}</label>
        <input id="fw-dob" type="date" name="dob" class="form-control" value="{{ $dt('dob') }}" max="{{ now()->subYears(18)->format('Y-m-d') }}" @if($strict) required @endif>
    </div>
    <div class="col-md-3">
        <label for="fw-marital" class="form-label">Marital status {!! $req !!}</label>
        <select id="fw-marital" name="marital_status" class="form-select" @if($strict) required @endif>
            <option value="">— Select —</option>
            @foreach($F::MARITAL_STATUSES as $ms)<option value="{{ $ms }}" @selected($v('marital_status') === $ms)>{{ $ms }}</option>@endforeach
        </select>
    </div>
    <div class="col-md-3">
        <label for="fw-caste" class="form-label">Community {!! $req !!}</label>
        <select id="fw-caste" name="caste" class="form-select" @if($strict) required @endif>
            <option value="">— Select —</option>
            @foreach($F::CASTES as $cv => $cl)<option value="{{ $cv }}" @selected($v('caste') === $cv)>{{ $cl }}</option>@endforeach
        </select>
    </div>
    <div class="col-md-3">
        <label for="fw-religion" class="form-label">Religion {!! $req !!}</label>
        <select id="fw-religion" name="religion" class="form-select" @if($strict) required @endif>
            <option value="">— Select —</option>
            @foreach($F::RELIGIONS as $rl)<option value="{{ $rl }}" @selected($v('religion') === $rl)>{{ $rl }}</option>@endforeach
        </select>
    </div>
    <div class="col-md-3">
        <label for="fw-nationality" class="form-label">Nationality {!! $req !!}</label>
        <select id="fw-nationality" name="nationality" class="form-select" @if($strict) required @endif>
            <option value="">— Select —</option>
            @foreach($F::NATIONALITIES as $nv => $nl)<option value="{{ $nv }}" @selected($v('nationality', 'India') === $nv)>{{ $nl }}</option>@endforeach
        </select>
    </div>
    <div class="col-md-3">
        <label for="fw-pc" class="form-label">Physically challenged {!! $req !!}</label>
        <select id="fw-pc" name="physically_challenged" class="form-select" @if($strict) required @endif>
            <option value="">— Select —</option>
            <option value="NO" @selected($v('physically_challenged') === 'NO')>No</option>
            <option value="YES" @selected($v('physically_challenged') === 'YES')>Yes</option>
        </select>
    </div>
    <div class="col-md-3">
        <label for="fw-bg" class="form-label">Blood group {!! $req !!}</label>
        <select id="fw-bg" name="blood_group" class="form-select" @if($strict) required @endif>
            <option value="">— Select —</option>
            @foreach($F::BLOOD_GROUPS as $bg)<option value="{{ $bg }}" @selected($v('blood_group') === $bg)>{{ $bg }}</option>@endforeach
        </select>
    </div>
    <div class="col-md-3">
        <label for="fw-aadhaar" class="form-label">Aadhaar number {!! $req !!}</label>
        <input id="fw-aadhaar" name="aadhaar_no" class="form-control" inputmode="numeric" maxlength="12" value="{{ old('aadhaar_no') }}" @if($strict) required @endif>
        <div class="form-text">@if(!empty($fellow->aadhaar_last4))On record: XXXX XXXX {{ $fellow->aadhaar_last4 }}. @endif Only the last four digits are stored.</div>
    </div>
    <div class="col-md-4">
        <label for="fw-mobile" class="form-label">Mobile @if(empty($mobileOptional))<span class="text-danger req">*</span>@endif</label>
        <input id="fw-mobile" type="tel" name="mobile" class="form-control" maxlength="15" value="{{ $v('mobile') }}" @if(empty($mobileOptional)) required @endif autocomplete="tel" inputmode="tel">
    </div>
    <div class="col-md-4">
        <label for="fw-whatsapp" class="form-label">WhatsApp</label>
        <input id="fw-whatsapp" type="tel" name="whatsapp" class="form-control" maxlength="15" value="{{ $v('whatsapp') }}" placeholder="If different" inputmode="tel">
    </div>
    <div class="col-md-4">
        <label for="fw-email" class="form-label">Email {!! $req !!}</label>
        <input id="fw-email" type="email" name="email" class="form-control" maxlength="150" value="{{ $v('email') }}" autocomplete="email" @if($strict) required @endif>
    </div>
</div>

{!! $bar('Complete address for correspondence') !!}
<div class="row g-3">
    <div class="col-md-4">
        <label for="fw-village" class="form-label">Village / locality {!! $req !!}</label>
        <input id="fw-village" name="village" class="form-control" maxlength="150" value="{{ $v('village') }}" @if($strict) required @endif>
    </div>
    <div class="col-md-4">
        <label for="fw-po" class="form-label">Post office {!! $req !!}</label>
        <input id="fw-po" name="post_office" class="form-control" maxlength="150" value="{{ $v('post_office') }}" @if($strict) required @endif>
    </div>
    <div class="col-md-4">
        <label for="fw-district" class="form-label">District {!! $req !!}</label>
        <input id="fw-district" name="district" class="form-control" maxlength="100" value="{{ $v('district') }}" @if($strict) required @endif>
    </div>
    <div class="col-md-4">
        <label for="fw-city" class="form-label">Postal city {!! $req !!}</label>
        <input id="fw-city" name="city" class="form-control" maxlength="100" value="{{ $v('city') }}" @if($strict) required @endif>
    </div>
    <div class="col-md-4">
        <label for="fw-state" class="form-label">State {!! $req !!}</label>
        <select id="fw-state" name="state" class="form-select" @if($strict) required @endif>
            <option value="">— Select state —</option>
            @foreach(\App\Support\IndiaGeo::states() as $st)<option value="{{ $st }}" @selected($v('state') === $st)>{{ $st }}</option>@endforeach
        </select>
    </div>
    <div class="col-md-4">
        <label for="fw-pin" class="form-label">PIN code {!! $req !!}</label>
        <input id="fw-pin" name="pin_code" class="form-control" inputmode="numeric" maxlength="6" value="{{ $v('pin_code') }}" @if($strict) required @endif>
    </div>
</div>

{!! $bar('Photograph, signature &amp; Aadhaar') !!}
<div class="row g-3">
    <div class="col-md-4">
        <label for="fw-photo" class="form-label">Passport photo @unless($editing)<span class="text-danger req">*</span>@endunless</label>
        <input id="fw-photo" type="file" name="photo" class="form-control" accept="image/jpeg,image/png,image/webp" @unless($editing) required @endunless>
        <div class="form-text">JPG/PNG/WEBP, up to 2 MB.@if($editing) Leave empty to keep the current photo.@endif</div>
        @if(!empty($fellow->photo))<img src="{{ asset('storage/' . $fellow->photo) }}" alt="Current photo" width="64" height="78" class="mt-2 rounded border" style="object-fit:cover">@endif
    </div>
    <div class="col-md-4">
        <label for="fw-sign" class="form-label">Signature of the applicant {!! $req !!}</label>
        <input id="fw-sign" type="file" name="signature" class="form-control" accept="image/jpeg,image/png" @if($strict && !$editing) required @endif>
        <div class="form-text">JPG/PNG, up to 2 MB.@if($editing) Leave empty to keep the current one.@endif</div>
        @if(!empty($fellow->signature))<img src="{{ asset('storage/' . $fellow->signature) }}" alt="Current signature" height="40" class="mt-2 border rounded bg-white p-1">@endif
    </div>
    <div class="col-md-4">
        <label for="fw-aadhaar-doc" class="form-label">Aadhaar card copy {!! $req !!}</label>
        <input id="fw-aadhaar-doc" type="file" name="aadhaar_doc" class="form-control" accept="application/pdf,image/jpeg,image/png" @if($strict && !$editing) required @endif>
        <div class="form-text">PDF/JPG/PNG, up to 2 MB.@if($editing) Leave empty to keep the current one.@endif</div>
    </div>
</div>

{!! $bar('Fellowship &amp; professional details') !!}
<div class="row g-3">
    <div class="col-md-6">
        <label for="fw-course" class="form-label">Fellowship course <span class="text-danger req">*</span></label>
        <select id="fw-course" name="fellowship_course" class="form-select" required>
            <option value="">— Select a fellowship —</option>
            @foreach($courses as $c)
                <option value="{{ $c }}" @selected($v('fellowship_course') === $c) @if($fees) data-fee="{{ number_format((float) ($fees[$c] ?? 0), 2, '.', '') }}" data-fee-intl="{{ \App\Support\IntlFee::amount($fees[$c] ?? 0) }}" @endif>{{ $c }}</option>
            @endforeach
        </select>
        @if($fees)<div class="form-text" id="fw-fee-note" aria-live="polite">{{ $feeNote ?? 'Fee' }}: <strong id="fw-fee">—</strong></div>
        <div class="form-text" id="fw-fee-intl-note" aria-live="polite" hidden>International applicants: <strong id="fw-fee-intl">—</strong><br><span class="text-muted">{{ \App\Support\IntlFee::note() }}</span></div>@endif
    </div>
    <div class="col-md-6">
        <label for="fw-field" class="form-label">“In the field of” (prints on the certificate) <span class="text-danger req">*</span></label>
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
        var feeIntl = document.getElementById('fw-fee-intl'), feeIntlNote = document.getElementById('fw-fee-intl-note');
        if (!c) return;
        function sync() {
            var o = c.options[c.selectedIndex];
            if (fee) fee.textContent = o && o.getAttribute('data-fee') !== null ? '₹' + Number(o.getAttribute('data-fee')).toLocaleString('en-IN', { minimumFractionDigits: 2 }) : '—';
            // Twice the Indian fee, worked out on the server so the rate lives in one place.
            if (feeIntl && feeIntlNote) {
                var intl = o ? o.getAttribute('data-fee-intl') : null;
                feeIntl.textContent = intl || '—';
                feeIntlNote.hidden = !intl;
            }
            if (f && f.value.trim() === '' && c.value) f.value = c.value.replace(/^\s*fellowship\s+(in|of)\s+/i, '').trim();
        }
        c.addEventListener('change', sync);
        if (fee) sync();
    })();
</script>
