<x-panel-page title="Mobile app — signed-in students" :back="route('admindashboard')" back-label="Admin panel">
    <div class="pp-card">
        <form method="GET" class="row g-2 align-items-end mb-3">
            <div class="col-md-6"><label class="form-label small" for="as-q">Enrollment no. or name</label><input class="form-control" id="as-q" name="q" value="{{ $q }}" maxlength="100"></div>
            <div class="col-md-2"><button class="btn btn-brand w-100" type="submit"><i class="bi bi-search me-1"></i>Search</button></div>
            <div class="col-md-4 text-md-end small text-muted">{{ $total }} student(s) signed in on the app. A sign-in lasts 90 days; signing in on the website or another phone ends it.</div>
        </form>
        @if(session('success'))<div class="alert alert-success py-2">{{ session('success') }}</div>@endif
        @if($tokens->isEmpty())
            <p class="text-muted mb-0">No one is signed in on the mobile app{{ $q !== '' ? ' for this search' : '' }}.</p>
        @else
        <div class="table-responsive">
            <table class="table table-sm align-middle mb-0">
                <thead><tr><th>Student</th><th>Enrollment no.</th><th>Device</th><th>Signed in</th><th>Last used</th><th>Expires</th><th></th></tr></thead>
                <tbody>
                @foreach($tokens as $t)
                    <tr>
                        <td>{{ $t->name }}</td>
                        <td>{{ $t->enrollment_no }}</td>
                        <td>{{ $t->device }}</td>
                        <td>{{ \Illuminate\Support\Carbon::parse($t->created_at)->format('d M Y, h:i A') }}</td>
                        <td>{{ $t->last_used_at ? \Illuminate\Support\Carbon::parse($t->last_used_at, 'UTC')->tz('Asia/Kolkata')->format('d M Y, h:i A') : '—' }}</td>
                        <td>{{ \Illuminate\Support\Carbon::parse($t->expires_at, 'UTC')->tz('Asia/Kolkata')->format('d M Y') }}</td>
                        <td class="text-end">
                            <form method="POST" action="{{ route('admin-app-signins-revoke', $t->id) }}" onsubmit="return confirm('Sign this student out of the mobile app?')">
                                @csrf
                                <button class="btn btn-sm btn-outline-danger" type="submit"><i class="bi bi-box-arrow-right me-1"></i>Sign out</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $tokens->links() }}</div>
        @endif
    </div>
</x-panel-page>
