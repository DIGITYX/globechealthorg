<x-platform-layout :title="$tenant->name">
    @php
        $until = $tenant->is_primary ? null : ($tenant->status === 'trial' ? $tenant->trial_ends_on : $tenant->paid_until);
        $lim = fn ($k) => $tenant->plan?->limit($k);
        $fmtLim = fn ($used, $max) => ($used === null ? '—' : number_format($used)) . ($max ? ' / ' . number_format($max) : '');
    @endphp
    <div class="d-flex flex-wrap gap-2 align-items-center mb-3">
        <span class="badge badge-st-{{ $tenant->status }} fs-6">{{ \App\Models\Platform\Tenant::STATUSES[$tenant->status] ?? $tenant->status }}</span>
        @if(!$tenant->isOpen())<span class="badge text-bg-danger fs-6">Closed: {{ $tenant->closedReason() }}</span>@endif
        <span class="text-secondary small">{{ $tenant->slug }} · database {{ $tenant->db_database }} · {{ $tenant->is_primary ? 'open always (primary)' : ($until ? 'open until ' . $until->format('d M Y') : 'no end date') }}</span>
        <a href="{{ route('platform') }}" class="btn btn-sm btn-outline-secondary ms-auto"><i class="bi bi-arrow-left me-1"></i>All institutes</a>
    </div>
    <div class="row g-3 mb-3">
        <div class="col-6 col-lg-3"><div class="pf-card pf-k h-100"><div class="l">Students</div><div class="v">{{ $fmtLim($usage['students'], $lim('students')) }}</div></div></div>
        <div class="col-6 col-lg-3"><div class="pf-card pf-k h-100"><div class="l">Study centres</div><div class="v">{{ $fmtLim($usage['centres'], $lim('centres')) }}</div></div></div>
        <div class="col-6 col-lg-3"><div class="pf-card pf-k h-100"><div class="l">Staff logins</div><div class="v">{{ $fmtLim($usage['staff'], $lim('staff')) }}</div></div></div>
        <div class="col-6 col-lg-3"><div class="pf-card pf-k h-100"><div class="l">Uploads</div><div class="v">{{ $usage['storage_mb'] === null ? '—' : number_format($usage['storage_mb']) . ' MB' }}</div><div class="small text-secondary">{{ $lim('storage_gb') ? 'of ' . $lim('storage_gb') . ' GB' : '' }}</div></div></div>
    </div>
    <div class="row g-3">
        <div class="col-lg-7">
            <form method="POST" action="{{ route('platform-tenant-update', $tenant->id) }}" class="pf-card mb-3" enctype="multipart/form-data">
                @csrf
                <h2>Name, branding &amp; contact</h2>
                <div class="d-flex align-items-center gap-3 mb-3 p-2 rounded" style="background:{{ $tenant->primary_color }}">
                    <img src="{{ $tenant->logo_path ? asset('storage/' . $tenant->logo_path) : asset('assets/images/institute-default-logo.svg') }}" alt="Current logo" style="height:56px;width:56px;object-fit:contain;background:#fff;border-radius:10px;padding:4px">
                    <div class="flex-grow-1">
                        <label class="form-label small fw-semibold mb-1" for="lg" style="color:{{ $tenant->accent_color }}">Logo (PNG, JPG or WEBP, up to 2 MB)</label>
                        <input type="file" class="form-control form-control-sm" id="lg" name="logo" accept=".png,.jpg,.jpeg,.webp,image/png,image/jpeg,image/webp">
                    </div>
                    @if($tenant->logo_path)<div class="form-check text-white small"><input class="form-check-input" type="checkbox" id="rl" name="remove_logo" value="1"><label class="form-check-label" for="rl">Remove</label></div>@endif
                </div>
                <div class="row g-2">
                    <div class="col-md-8"><label class="form-label small fw-semibold" for="n">Full name</label><input class="form-control" id="n" name="name" value="{{ old('name', $tenant->name) }}" required maxlength="200"></div>
                    <div class="col-md-4"><label class="form-label small fw-semibold" for="sn">Short name</label><input class="form-control" id="sn" name="short_name" value="{{ old('short_name', $tenant->short_name) }}" maxlength="40"></div>
                    <div class="col-md-6"><label class="form-label small fw-semibold" for="hi">Hindi name</label><input class="form-control" id="hi" name="name_hi" value="{{ old('name_hi', $tenant->name_hi) }}" maxlength="200"></div>
                    <div class="col-md-6"><label class="form-label small fw-semibold" for="bn">Bengali name</label><input class="form-control" id="bn" name="name_bn" value="{{ old('name_bn', $tenant->name_bn) }}" maxlength="200"></div>
                    <div class="col-12"><label class="form-label small fw-semibold" for="tg">Tagline under the name <span class="text-secondary fw-normal">(e.g. "Affiliated to …"; empty = none)</span></label><input class="form-control" id="tg" name="tagline" value="{{ old('tagline', $tenant->tagline) }}" maxlength="160"></div>
                    <div class="col-6 col-md-3"><label class="form-label small fw-semibold" for="pc">Main colour</label><input type="color" class="form-control form-control-color w-100" id="pc" name="primary_color" value="{{ old('primary_color', $tenant->primary_color) }}"></div>
                    <div class="col-6 col-md-3"><label class="form-label small fw-semibold" for="ac">Accent colour</label><input type="color" class="form-control form-control-color w-100" id="ac" name="accent_color" value="{{ old('accent_color', $tenant->accent_color) }}"></div>
                    <div class="col-md-6"><label class="form-label small fw-semibold" for="pl">Plan</label><select class="form-select" id="pl" name="plan_id"><option value="">None</option>@foreach($plans as $p)<option value="{{ $p->id }}" @selected($tenant->plan_id == $p->id)>{{ $p->name }}</option>@endforeach</select></div>
                    <div class="col-md-4"><label class="form-label small fw-semibold" for="cn">Contact person</label><input class="form-control" id="cn" name="contact_name" value="{{ old('contact_name', $tenant->contact_name) }}" maxlength="120"></div>
                    <div class="col-md-4"><label class="form-label small fw-semibold" for="ce">Email</label><input class="form-control" type="email" id="ce" name="contact_email" value="{{ old('contact_email', $tenant->contact_email) }}" maxlength="190"></div>
                    <div class="col-md-4"><label class="form-label small fw-semibold" for="cp">Phone</label><input class="form-control" id="cp" name="contact_phone" value="{{ old('contact_phone', $tenant->contact_phone) }}" maxlength="30"></div>
                    <div class="col-12"><label class="form-label small fw-semibold" for="ad">Address</label><input class="form-control" id="ad" name="address" value="{{ old('address', $tenant->address) }}" maxlength="250"></div>
                    @unless($tenant->is_primary)
                        <div class="col-md-6"><label class="form-label small fw-semibold" for="te">Trial ends</label><input type="date" class="form-control" id="te" name="trial_ends_on" value="{{ optional($tenant->trial_ends_on)->toDateString() }}"></div>
                        <div class="col-md-6"><label class="form-label small fw-semibold" for="pu">Paid until</label><input type="date" class="form-control" id="pu" name="paid_until" value="{{ optional($tenant->paid_until)->toDateString() }}"></div>
                    @endunless
                </div>
                <button class="btn btn-pf mt-3" type="submit">Save</button>
            </form>
            <div class="pf-card" id="subs">
                <h2>Subscriptions</h2>
                <form method="POST" action="{{ route('platform-subscription-store', $tenant->id) }}" class="row g-2 align-items-end border rounded p-2 mb-3">
                    @csrf
                    <div class="col-md-4"><label class="form-label small mb-1" for="sp">Plan</label><select class="form-select form-select-sm" id="sp" name="plan_id" required>@foreach($plans as $p)<option value="{{ $p->id }}" data-m="{{ $p->price_monthly }}" data-y="{{ $p->price_yearly }}" @selected($tenant->plan_id == $p->id)>{{ $p->name }}</option>@endforeach</select></div>
                    <div class="col-6 col-md-2"><label class="form-label small mb-1" for="sc">Cycle</label><select class="form-select form-select-sm" id="sc" name="cycle"><option value="yearly">Yearly</option><option value="monthly">Monthly</option></select></div>
                    <div class="col-6 col-md-3"><label class="form-label small mb-1" for="ss">Starts</label><input type="date" class="form-control form-control-sm" id="ss" name="starts_on" value="{{ ($tenant->paid_until && $tenant->paid_until->isFuture()) ? $tenant->paid_until->copy()->addDay()->toDateString() : now('Asia/Kolkata')->toDateString() }}" required></div>
                    <div class="col-6 col-md-3"><label class="form-label small mb-1" for="sa">Amount (₹)</label><input type="number" class="form-control form-control-sm" id="sa" name="amount" min="0" step="1" required></div>
                    <div class="col-6 col-md-3"><label class="form-label small mb-1" for="sst">Status</label><select class="form-select form-select-sm" id="sst" name="status"><option value="paid">Paid now</option><option value="pending">Invoice, not paid yet</option></select></div>
                    <div class="col-6 col-md-3"><label class="form-label small mb-1" for="sm">Paid by</label><select class="form-select form-select-sm" id="sm" name="payment_mode"><option value="">—</option>@foreach($modes as $k => $m)<option value="{{ $k }}">{{ $m }}</option>@endforeach</select></div>
                    <div class="col-6 col-md-3"><label class="form-label small mb-1" for="sr">Reference</label><input class="form-control form-control-sm" id="sr" name="payment_ref" maxlength="120" placeholder="UTR"></div>
                    <div class="col-6 col-md-3"><button class="btn btn-sm btn-pf w-100" type="submit">Add</button></div>
                </form>
                @forelse($tenant->subscriptions as $s)
                    <div class="d-flex flex-wrap gap-2 align-items-center border-top py-2 small">
                        <div class="me-auto"><strong>{{ $s->plan?->name ?? '—' }}</strong> · {{ ucfirst($s->cycle) }} · {{ $s->starts_on->format('d M Y') }} – {{ $s->ends_on->format('d M Y') }}<div class="text-secondary">₹{{ number_format($s->amount, 0) }}@if($s->paid_on) · paid {{ $s->paid_on->format('d M Y') }} ({{ $modes[$s->payment_mode] ?? $s->payment_mode }}{{ $s->payment_ref ? ', ' . $s->payment_ref : '' }})@endif</div>
                            @if($s->submitted_at)<div class="text-primary">Sent by the institute ({{ $s->submitted_by }}) {{ \Illuminate\Support\Carbon::parse($s->submitted_at, 'UTC')->tz('Asia/Kolkata')->format('d M Y, h:i A') }}@if($s->status === 'pending') · {{ $modes[$s->payment_mode] ?? $s->payment_mode }} {{ $s->payment_ref }}@endif @if($s->proof_path)· <a href="{{ route('platform-subscription-proof', [$tenant->id, $s->id]) }}" target="_blank" rel="noopener">View proof</a>@endif</div>@endif
                            @if($s->notes)<div class="text-secondary">{{ $s->notes }}</div>@endif</div>
                        @if($s->status === 'pending')
                            <form method="POST" action="{{ route('platform-subscription-paid', [$tenant->id, $s->id]) }}" class="d-flex gap-1">@csrf
                                <select class="form-select form-select-sm" name="payment_mode" aria-label="Paid by">@foreach($modes as $k => $m)<option value="{{ $k }}" @selected($s->payment_mode === $k)>{{ $m }}</option>@endforeach</select>
                                <input class="form-control form-control-sm" name="payment_ref" value="{{ $s->payment_ref }}" placeholder="UTR" aria-label="Reference" style="width:110px">
                                <input type="date" class="form-control form-control-sm" name="paid_on" value="{{ now('Asia/Kolkata')->toDateString() }}" aria-label="Paid on">
                                <button class="btn btn-sm btn-success">Paid</button>
                            </form>
                            @if($s->submitted_at)
                                <form method="POST" action="{{ route('platform-subscription-reject', [$tenant->id, $s->id]) }}" class="d-flex gap-1" onsubmit="return confirm('Mark this payment as not accepted?');">@csrf
                                    <input class="form-control form-control-sm" name="reason" placeholder="Why not accepted" aria-label="Reason not accepted" required maxlength="200" style="width:150px">
                                    <button class="btn btn-sm btn-outline-danger">Not accepted</button>
                                </form>
                            @endif
                        @else
                            <span class="badge {{ $s->status === 'paid' ? 'text-bg-success' : 'text-bg-secondary' }}">{{ ucfirst($s->status) }}</span>
                        @endif
                    </div>
                @empty
                    <p class="small text-secondary mb-0">No subscription yet.</p>
                @endforelse
            </div>
        </div>
        <div class="col-lg-5">
            <div class="pf-card mb-3">
                <h2>Web addresses</h2>
                @foreach($tenant->domains as $d)
                    <div class="d-flex flex-wrap align-items-center gap-2 border-top py-2 small">
                        <a href="https://{{ $d->domain }}" target="_blank" rel="noopener" class="me-auto">{{ $d->domain }}</a>
                        @if($d->is_primary)<span class="badge text-bg-dark">Main</span>@endif
                        <span class="badge {{ ['active' => 'text-bg-success', 'failed' => 'text-bg-danger'][$d->ssl_status] ?? 'text-bg-warning' }}">SSL {{ $d->ssl_status }}</span>
                        @if($d->ssl_status !== 'active')
                            <form method="POST" action="{{ route('platform-domain-retry', [$tenant->id, $d->id]) }}">@csrf<button class="btn btn-sm btn-link p-0">Retry now</button></form>
                        @endif
                        @unless($tenant->is_primary && $tenant->domains->count() <= 1)
                            <form method="POST" action="{{ route('platform-domain-remove', [$tenant->id, $d->id]) }}" onsubmit="return confirm('Remove {{ $d->domain }}?');">@csrf<button class="btn btn-sm btn-link text-danger p-0" aria-label="Remove {{ $d->domain }}"><i class="bi bi-x-lg"></i></button></form>
                        @endunless
                        @if($d->ssl_note || $d->ssl_checked_at || $d->ssl_expires_on)
                            <div class="w-100 text-secondary" style="font-size:12px">
                                {{ $d->ssl_note }}
                                @if($d->ssl_checked_at) · checked {{ \Illuminate\Support\Carbon::parse($d->ssl_checked_at, 'UTC')->tz('Asia/Kolkata')->diffForHumans() }}@endif
                                @if($d->ssl_status === 'active' && $d->ssl_expires_on) · renews automatically (valid to {{ \Illuminate\Support\Carbon::parse($d->ssl_expires_on)->format('d M Y') }})@endif
                            </div>
                        @endif
                    </div>
                @endforeach
                <form method="POST" action="{{ route('platform-domain-add', $tenant->id) }}" class="d-flex gap-2 mt-2">@csrf<label class="visually-hidden" for="nd">New web address</label><input class="form-control form-control-sm" id="nd" name="domain" placeholder="portal.institute.com" required><button class="btn btn-sm btn-outline-secondary">Add</button></form>
                <p class="small text-secondary mt-2 mb-0">The institute points the address's <strong>A record</strong> to <code>{{ $serverIp }}</code>. The secure certificate is then issued on the server.</p>
            </div>
            @unless($tenant->is_primary)
                <div class="pf-card mb-3">
                    <h2>Email</h2>
                    <p class="small text-secondary">Emails to its students and centres carry <strong>{{ $tenant->name }}</strong> as the sender name{{ $tenant->contact_email ? ' and replies go to ' . $tenant->contact_email : '' }}. To send from its own address, add its mail server (optional).</p>
                    <form method="POST" action="{{ route('platform-tenant-mail', $tenant->id) }}" class="row g-2">
                        @csrf
                        <div class="col-12"><label class="form-label small mb-1" for="mf">Send from</label><input type="email" class="form-control form-control-sm" id="mf" name="mail_from_address" value="{{ old('mail_from_address', $tenant->mail_from_address) }}" placeholder="noreply@institute.com" maxlength="190"></div>
                        <div class="col-8"><label class="form-label small mb-1" for="mh">Mail server</label><input class="form-control form-control-sm" id="mh" name="mail_host" value="{{ old('mail_host', $tenant->mail_host) }}" placeholder="smtp.hostinger.com" maxlength="190"></div>
                        <div class="col-4"><label class="form-label small mb-1" for="mp">Port</label><select class="form-select form-select-sm" id="mp" name="mail_port">@foreach([587, 465, 25, 2525] as $p)<option value="{{ $p }}" @selected((int) old('mail_port', $tenant->mail_port ?: 587) === $p)>{{ $p }}</option>@endforeach</select></div>
                        <div class="col-6"><label class="form-label small mb-1" for="mu">Username</label><input class="form-control form-control-sm" id="mu" name="mail_username" value="{{ old('mail_username', $tenant->mail_username) }}" maxlength="190" autocomplete="off"></div>
                        <div class="col-6"><label class="form-label small mb-1" for="mw">Password</label><input type="password" class="form-control form-control-sm" id="mw" name="mail_password" maxlength="190" autocomplete="new-password" placeholder="{{ $tenant->mail_password ? 'Saved - leave empty to keep' : '' }}"></div>
                        <div class="col-6"><label class="form-label small mb-1" for="me">Security</label><select class="form-select form-select-sm" id="me" name="mail_encryption"><option value="tls" @selected($tenant->mail_encryption !== 'ssl')>TLS (587)</option><option value="ssl" @selected($tenant->mail_encryption === 'ssl')>SSL (465)</option></select></div>
                        <div class="col-6 d-flex align-items-end gap-2"><button class="btn btn-sm btn-pf" type="submit">Save</button>@if($tenant->mail_host)<button class="btn btn-sm btn-link text-danger p-0" type="submit" name="clear_mail" value="1" onclick="return confirm('Remove the own mail server?')">Remove</button>@endif</div>
                    </form>
                    <form method="POST" action="{{ route('platform-tenant-mail-test', $tenant->id) }}" class="mt-2">@csrf<button class="btn btn-sm btn-outline-secondary" type="submit"><i class="bi bi-envelope me-1"></i>Send me a test email</button> <span class="small text-secondary">{{ $tenant->usesOwnMail() ? 'Uses its own mail server.' : 'Uses the platform mail server.' }}</span></form>
                </div>
                <form method="POST" action="{{ route('platform-tenant-status', $tenant->id) }}" class="pf-card">
                    @csrf
                    <h2>Account status</h2>
                    <select class="form-select mb-2" name="status" aria-label="Status">@foreach(\App\Models\Platform\Tenant::STATUSES as $k => $label)<option value="{{ $k }}" @selected($tenant->status === $k)>{{ $label }}</option>@endforeach</select>
                    <input class="form-control mb-2" name="reason" value="{{ $tenant->suspend_reason }}" maxlength="250" placeholder="Reason shown to visitors when suspended" aria-label="Reason">
                    <button class="btn btn-outline-danger btn-sm" type="submit">Update status</button>
                    <p class="small text-secondary mt-2 mb-0">Suspended or cancelled institutes show a "temporarily unavailable" page; their data stays.</p>
                </form>
            @endunless
        </div>
    </div>
    <script>
        (function () {
            var p = document.getElementById('sp'), c = document.getElementById('sc'), a = document.getElementById('sa');
            function fill() { var o = p.options[p.selectedIndex]; if (o) a.value = Math.round(c.value === 'monthly' ? o.dataset.m : o.dataset.y); }
            p.addEventListener('change', fill); c.addEventListener('change', fill); fill();
        })();
    </script>
</x-platform-layout>
