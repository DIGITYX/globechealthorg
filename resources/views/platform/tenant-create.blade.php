<x-platform-layout title="New institute">
    <form method="POST" action="{{ route('platform-tenant-store') }}" class="row g-3">
        @csrf
        <div class="col-lg-8">
            <div class="pf-card mb-3">
                <h2>Institute</h2>
                <div class="row g-2">
                    <div class="col-md-8"><label class="form-label small fw-semibold" for="n">Full name</label><input class="form-control" id="n" name="name" value="{{ old('name') }}" required maxlength="200" placeholder="Sunrise Paramedical Institute"></div>
                    <div class="col-md-4"><label class="form-label small fw-semibold" for="sn">Short name</label><input class="form-control" id="sn" name="short_name" value="{{ old('short_name') }}" maxlength="40" placeholder="SPI"></div>
                    <div class="col-md-6"><label class="form-label small fw-semibold" for="hi">Name in Hindi <span class="text-secondary fw-normal">(optional)</span></label><input class="form-control" id="hi" name="name_hi" value="{{ old('name_hi') }}" maxlength="200"></div>
                    <div class="col-md-6"><label class="form-label small fw-semibold" for="bn">Name in Bengali <span class="text-secondary fw-normal">(optional)</span></label><input class="form-control" id="bn" name="name_bn" value="{{ old('name_bn') }}" maxlength="200"></div>
                    <div class="col-md-4"><label class="form-label small fw-semibold" for="sl">Short code</label><input class="form-control" id="sl" name="slug" value="{{ old('slug') }}" required maxlength="39" pattern="[a-z0-9][a-z0-9-]+" placeholder="sunrise"><small class="text-secondary">Small letters, digits, dashes. Cannot change later.</small></div>
                    <div class="col-md-8"><label class="form-label small fw-semibold" for="d">Web address <span class="text-secondary fw-normal">(optional now)</span></label><input class="form-control" id="d" name="domain" value="{{ old('domain') }}" maxlength="190" placeholder="portal.sunriseinstitute.com"><small class="text-secondary">Its A record must point to {{ $serverIp }}.</small></div>
                </div>
            </div>
            <div class="pf-card">
                <h2>Contact</h2>
                <div class="row g-2">
                    <div class="col-md-4"><label class="form-label small fw-semibold" for="cn">Contact person</label><input class="form-control" id="cn" name="contact_name" value="{{ old('contact_name') }}" maxlength="120"></div>
                    <div class="col-md-4"><label class="form-label small fw-semibold" for="ce">Email</label><input class="form-control" type="email" id="ce" name="contact_email" value="{{ old('contact_email') }}" maxlength="190"></div>
                    <div class="col-md-4"><label class="form-label small fw-semibold" for="cp">Phone</label><input class="form-control" id="cp" name="contact_phone" value="{{ old('contact_phone') }}" maxlength="30"></div>
                    <div class="col-12"><label class="form-label small fw-semibold" for="ad">Address</label><input class="form-control" id="ad" name="address" value="{{ old('address') }}" maxlength="250"></div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="pf-card mb-3">
                <h2>Plan &amp; trial</h2>
                <label class="form-label small fw-semibold" for="pl">Plan</label>
                <select class="form-select mb-2" id="pl" name="plan_id"><option value="">Decide later</option>@foreach($plans as $p)<option value="{{ $p->id }}" @selected(old('plan_id') == $p->id)>{{ $p->name }} — ₹{{ number_format($p->price_yearly, 0) }}/year</option>@endforeach</select>
                <label class="form-label small fw-semibold" for="td">Free trial (days)</label>
                <input class="form-control" type="number" id="td" name="trial_days" value="{{ old('trial_days', 14) }}" min="0" max="90" required>
            </div>
            <div class="pf-card mb-3">
                <h2>First admin login</h2>
                <p class="small text-secondary">The institute's admin signs in at <code>/admin-login</code> on its web address and can change the password there.</p>
                <label class="form-label small fw-semibold" for="ae">Admin email</label><input class="form-control mb-2" type="email" id="ae" name="admin_email" value="{{ old('admin_email') }}" required maxlength="190" autocomplete="off">
                <label class="form-label small fw-semibold" for="ap">Admin password</label><input class="form-control" type="password" id="ap" name="admin_password" required minlength="10" maxlength="100" autocomplete="new-password">
                <small class="text-secondary">At least 10 characters. Share it with the institute privately.</small>
            </div>
            <button class="btn btn-pf w-100" type="submit"><i class="bi bi-rocket-takeoff me-1"></i>Create institute</button>
            <p class="small text-secondary mt-2">Creates its own database (about 200 empty tables) — takes a few seconds.</p>
        </div>
    </form>
</x-platform-layout>
