<x-panel-page title="ERP — Fee plans" :back="route('erp-fees')" back-label="Fees & Accounts">
    <div class="pp-card mb-3">
        <h2>New fee plan</h2>
        <form method="POST" action="{{ route('erp-plan-store') }}" class="row g-2 align-items-end">
            @csrf
            <div class="col-md-6"><label class="form-label small" for="fp-course">Course</label>
                <select class="form-select" id="fp-course" name="course_name" required><option value="">Choose a course…</option>@foreach($courses as $c)<option value="{{ $c }}">{{ $c }}</option>@endforeach</select></div>
            <div class="col-md-4"><label class="form-label small" for="fp-name">Plan name (optional)</label><input class="form-control" id="fp-name" name="name" maxlength="255" placeholder="e.g. 2026-27 standard"></div>
            <div class="col-md-2"><button class="btn btn-brand w-100" type="submit">Create</button></div>
            <div class="col-12 form-text">Instalments are filled in from the course master (admission, registration and each semester/year fee). You can change them after.</div>
        </form>
    </div>
    <div class="pp-card">
        @if($plans->isEmpty())
            <p class="text-muted mb-0">No fee plan yet.</p>
        @else
        <div class="table-responsive"><table class="table align-middle">
            <thead><tr><th>Plan</th><th>Course</th><th class="text-end">Total</th><th class="text-end">Students</th><th>Status</th><th></th></tr></thead>
            <tbody>
            @foreach($plans as $p)
                <tr>
                    <td><strong>{{ $p->name }}</strong></td>
                    <td><small>{{ $p->course_name }}</small></td>
                    <td class="text-end">{{ \App\Services\FeeService::inr((float) $p->total) }}</td>
                    <td class="text-end">{{ $p->students }}</td>
                    <td><span class="badge {{ $p->is_active ? 'text-bg-success' : 'text-bg-light border' }}">{{ $p->is_active ? 'Active' : 'Inactive' }}</span></td>
                    <td class="text-end"><a class="btn btn-sm btn-outline-secondary" href="{{ route('erp-plan', $p->id) }}">Open</a></td>
                </tr>
            @endforeach
            </tbody>
        </table></div>
        @endif
    </div>
</x-panel-page>
