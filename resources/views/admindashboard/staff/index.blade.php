<x-panel-page title="Online Exam Portal — Staff & Roles" :back="route('admindashboard')" back-label="Admin panel">
    <div class="row g-3">
        <div class="col-lg-4">
            <div class="pp-card h-100">
                <h2 class="mb-3">Add a staff account</h2>
                <form method="POST" action="{{ route('admin-staff-store') }}" autocomplete="off">
                    @csrf
                    <div class="mb-2"><label class="form-label small fw-semibold" for="s-name">Full name</label><input class="form-control" id="s-name" name="name" value="{{ old('name') }}" required maxlength="120"></div>
                    <div class="mb-2"><label class="form-label small fw-semibold" for="s-email">Email (used to sign in)</label><input type="email" class="form-control" id="s-email" name="email" value="{{ old('email') }}" required></div>
                    <div class="mb-2"><label class="form-label small fw-semibold" for="s-mobile">Mobile (optional)</label><input class="form-control" id="s-mobile" name="mobile" inputmode="numeric" maxlength="10" value="{{ old('mobile') }}"></div>
                    <div class="mb-2"><label class="form-label small fw-semibold" for="s-role">Role</label>
                        <select class="form-select" id="s-role" name="role" required>
                            @foreach($roles as $key => $label)<option value="{{ $key }}" {{ old('role') === $key ? 'selected' : '' }}>{{ $label }}</option>@endforeach
                        </select>
                    </div>
                    <div class="mb-2"><label class="form-label small fw-semibold" for="s-inst">Study centre (only for centre staff)</label>
                        <select class="form-select" id="s-inst" name="institute_name">
                            <option value="">All centres / head office</option>
                            @foreach($institutes as $inst)<option value="{{ $inst }}" {{ old('institute_name') === $inst ? 'selected' : '' }}>{{ $inst }}</option>@endforeach
                        </select>
                    </div>
                    <div class="mb-3"><label class="form-label small fw-semibold" for="s-pass">First password</label><input type="text" class="form-control" id="s-pass" name="password" required minlength="10" aria-describedby="s-pass-hint"><small id="s-pass-hint" class="text-muted">At least 10 characters with letters and numbers. Share it in person or by phone; never by email.</small></div>
                    <button class="btn btn-brand w-100" type="submit"><i class="bi bi-person-plus me-1"></i>Create account</button>
                </form>
                <p class="small text-muted mt-3 mb-0">Staff sign in at <strong>Employee Login</strong> and always get a one-time code by email.</p>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="pp-card mb-3">
                <h2 class="mb-2">What each role can do</h2>
                <ul class="small mb-0 ps-3">
                    @foreach($duties as $key => $text)<li><strong>{{ $roles[$key] }}:</strong> {{ $text }}</li>@endforeach
                </ul>
            </div>
            <div class="pp-card">
                <h2 class="mb-3">Staff accounts ({{ $staff->count() }})</h2>
                @if($staff->isEmpty())
                    <p class="text-muted mb-0">No staff accounts yet. Add the first one on the left.</p>
                @else
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead><tr><th>Name</th><th>Role</th><th>Centre</th><th>Last sign-in</th><th>Status</th><th class="text-end">Change</th></tr></thead>
                        <tbody>
                        @foreach($staff as $s)
                            <tr>
                                <td><strong>{{ $s->name }}</strong><br><small class="text-muted">{{ $s->email }}</small></td>
                                <td><span class="badge badge-role">{{ $s->roleLabel() }}</span></td>
                                <td><small>{{ $s->institute_name ?: 'All' }}</small></td>
                                <td><small>{{ $s->last_login_at?->format('d M Y, h:i A') ?? 'Never' }}</small></td>
                                <td>{!! $s->is_active ? '<span class="badge text-bg-success">Active</span>' : '<span class="badge text-bg-secondary">Disabled</span>' !!}</td>
                                <td class="text-end"><button class="btn btn-sm btn-outline-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#edit-{{ $s->id }}" aria-expanded="false" aria-controls="edit-{{ $s->id }}">Edit</button></td>
                            </tr>
                            <tr class="collapse" id="edit-{{ $s->id }}">
                                <td colspan="6" class="bg-light">
                                    <form method="POST" action="{{ route('admin-staff-update', $s) }}" class="row g-2 align-items-end">
                                        @csrf
                                        <div class="col-md-3"><label class="form-label small" for="r-{{ $s->id }}">Role</label><select class="form-select form-select-sm" id="r-{{ $s->id }}" name="role">@foreach($roles as $key => $label)<option value="{{ $key }}" {{ $s->role === $key ? 'selected' : '' }}>{{ $label }}</option>@endforeach</select></div>
                                        <div class="col-md-3"><label class="form-label small" for="i-{{ $s->id }}">Centre</label><select class="form-select form-select-sm" id="i-{{ $s->id }}" name="institute_name"><option value="">All</option>@foreach($institutes as $inst)<option value="{{ $inst }}" {{ $s->institute_name === $inst ? 'selected' : '' }}>{{ $inst }}</option>@endforeach</select></div>
                                        <div class="col-md-2"><label class="form-label small" for="a-{{ $s->id }}">Status</label><select class="form-select form-select-sm" id="a-{{ $s->id }}" name="is_active"><option value="1" {{ $s->is_active ? 'selected' : '' }}>Active</option><option value="0" {{ !$s->is_active ? 'selected' : '' }}>Disabled</option></select></div>
                                        <div class="col-md-2"><label class="form-label small" for="p-{{ $s->id }}">New password</label><input class="form-control form-control-sm" id="p-{{ $s->id }}" name="password" placeholder="Leave empty" minlength="10"></div>
                                        <div class="col-md-2"><button class="btn btn-sm btn-brand w-100" type="submit">Save</button></div>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
                @endif
            </div>
        </div>
    </div>
</x-panel-page>
