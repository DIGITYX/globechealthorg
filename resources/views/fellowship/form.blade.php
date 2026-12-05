@php
    $editing = (bool) $fellow->id;
    $d = fn ($v) => $v ? \Illuminate\Support\Carbon::parse($v)->format('Y-m-d') : '';
@endphp
<x-panel-page :title="$editing ? 'Fellowship — Edit ' . $fellow->name : 'Fellowship — Add fellow'" :back="route('admindashboard')" back-label="Admin panel">
    <div class="mb-3"><a href="{{ $editing ? route('fellowship-show', $fellow->id) : route('fellowship-index') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left" aria-hidden="true"></i> Back</a></div>
    <form method="POST" action="{{ $editing ? route('fellowship-update', $fellow->id) : route('fellowship-store') }}" enctype="multipart/form-data" class="pp-card">
        @csrf
        @if($editing)
            <p class="small text-muted">Fellowship ID <strong>{{ $fellow->fellow_no }}</strong> · Certificate No. <strong>{{ $fellow->certificate_no }}</strong> (numbers never change).</p>
        @else
            <p class="small text-muted">The Fellowship ID, certificate number and QR verification link are made automatically when you save.</p>
        @endif
        <div class="row g-3">
            <div class="col-md-6">
                <label for="fw-name" class="form-label">Name as printed <span class="text-danger">*</span></label>
                <input id="fw-name" name="name" class="form-control" required maxlength="150" value="{{ old('name', $fellow->name) }}" placeholder="Dr. Full Name">
                <div class="form-text">Include the title (Dr., Prof.) if it should appear on the certificate.</div>
            </div>
            <div class="col-md-3">
                <label for="fw-gender" class="form-label">Gender</label>
                <select id="fw-gender" name="gender" class="form-select">
                    <option value="">— (prints “his / her”)</option>
                    @foreach(['male' => 'Male (his)', 'female' => 'Female (her)', 'other' => 'Other (his / her)'] as $v => $l)
                        <option value="{{ $v }}" @selected(old('gender', $fellow->gender) === $v)>{{ $l }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label for="fw-dob" class="form-label">Date of birth</label>
                <input id="fw-dob" type="date" name="dob" class="form-control" value="{{ old('dob', $d($fellow->dob)) }}">
            </div>
            <div class="col-md-4">
                <label for="fw-photo" class="form-label">Photo @unless($editing)<span class="text-danger">*</span>@endunless</label>
                <input id="fw-photo" type="file" name="photo" class="form-control" accept="image/jpeg,image/png,image/webp" @unless($editing) required @endunless>
                <div class="form-text">Passport size, JPG/PNG/WEBP, up to 2 MB.@if($editing) Leave empty to keep the current photo.@endif</div>
                @if($fellow->photo)<img src="{{ asset('storage/' . $fellow->photo) }}" alt="Current photo" width="70" height="86" class="mt-2 rounded border" style="object-fit:cover">@endif
            </div>
            <div class="col-md-4">
                <label for="fw-email" class="form-label">Email</label>
                <input id="fw-email" type="email" name="email" class="form-control" maxlength="150" value="{{ old('email', $fellow->email) }}">
            </div>
            <div class="col-md-4">
                <label for="fw-mobile" class="form-label">Mobile</label>
                <input id="fw-mobile" type="tel" name="mobile" class="form-control" maxlength="20" value="{{ old('mobile', $fellow->mobile) }}">
            </div>

            <div class="col-md-6">
                <label for="fw-course" class="form-label">Fellowship course</label>
                <input id="fw-course" name="fellowship_course" class="form-control" list="fw-courses" maxlength="200" value="{{ old('fellowship_course', $fellow->fellowship_course) }}" placeholder="Choose or type">
                <datalist id="fw-courses">@foreach($courses as $c)<option value="{{ $c }}">@endforeach</datalist>
                <div class="form-text">Courses of the Fellowship department. Picking one fills the field below.</div>
            </div>
            <div class="col-md-6">
                <label for="fw-field" class="form-label">“In the field of” <span class="text-danger">*</span></label>
                <input id="fw-field" name="field" class="form-control" required maxlength="200" value="{{ old('field', $fellow->field) }}" placeholder="e.g. Medical Laboratory Technology">
            </div>
            <div class="col-md-6">
                <label for="fw-desig" class="form-label">Designation (ID card)</label>
                <input id="fw-desig" name="designation" class="form-control" maxlength="200" value="{{ old('designation', $fellow->designation) }}" placeholder="e.g. Consultant Pathologist">
            </div>
            <div class="col-md-6">
                <label for="fw-type" class="form-label">Fellowship type <span class="text-danger">*</span></label>
                <input id="fw-type" name="fellowship_type" class="form-control" required maxlength="200" value="{{ old('fellowship_type', $fellow->fellowship_type) }}">
            </div>
            <div class="col-md-3">
                <label for="fw-conf" class="form-label">Date of conferment <span class="text-danger">*</span></label>
                <input id="fw-conf" type="date" name="conferred_on" class="form-control" required value="{{ old('conferred_on', $d($fellow->conferred_on)) }}">
            </div>
            <div class="col-md-3">
                <label for="fw-place" class="form-label">Place of issue <span class="text-danger">*</span></label>
                <input id="fw-place" name="place_of_issue" class="form-control" required maxlength="120" value="{{ old('place_of_issue', $fellow->place_of_issue) }}">
            </div>
            <div class="col-md-3">
                <label for="fw-cvalid" class="form-label">Certificate valid upto <span class="text-danger">*</span></label>
                <input id="fw-cvalid" name="certificate_valid" class="form-control" required maxlength="60" value="{{ old('certificate_valid', $fellow->certificate_valid) }}">
            </div>
            <div class="col-md-3">
                <label for="fw-card" class="form-label">ID card valid upto</label>
                <input id="fw-card" type="date" name="card_valid_until" class="form-control" value="{{ old('card_valid_until', $d($fellow->card_valid_until)) }}">
            </div>
            <div class="col-md-4">
                <label for="fw-mem" class="form-label">Membership No.</label>
                <input id="fw-mem" name="membership_no" class="form-control" maxlength="40" value="{{ old('membership_no', $fellow->membership_no) }}" placeholder="Made automatically if empty">
            </div>
        </div>
        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn btn-brand"><i class="bi bi-check2 me-1" aria-hidden="true"></i>{{ $editing ? 'Save changes' : 'Add fellow' }}</button>
        </div>
    </form>
    <script>
        (function () {
            var c = document.getElementById('fw-course'), f = document.getElementById('fw-field');
            if (!c || !f) return;
            c.addEventListener('change', function () {
                if (f.value.trim() === '') f.value = c.value.replace(/^\s*fellowship\s+(in|of)\s+/i, '').trim();
            });
        })();
    </script>
</x-panel-page>
