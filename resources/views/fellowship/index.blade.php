<x-panel-page title="Fellowship — Fellows" :back="route('admindashboard')" back-label="Admin panel">
    <div class="d-flex flex-wrap gap-2 align-items-center mb-3">
        <a href="{{ route('fellowship-create') }}" class="btn btn-brand btn-sm"><i class="bi bi-person-plus me-1" aria-hidden="true"></i>Add fellow</a>
        <a href="{{ route('fellowship-settings') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-gear me-1" aria-hidden="true"></i>Certificate &amp; card settings</a>
        <span class="ms-auto small text-muted">Fellows get a Fellowship Certificate and a Fellowship ID Card only (no marksheet).</span>
    </div>

    <div class="row g-3 mb-3">
        @foreach([['All fellows', $counts->total ?? 0, null], ['Active', $counts->active ?? 0, 'active'], ['Revoked', $counts->revoked ?? 0, 'revoked']] as [$label, $n, $st])
            <div class="col-4 col-md-2">
                <a href="{{ route('fellowship-index', array_filter(['status' => $st, 'q' => $q])) }}" class="pp-card d-block text-decoration-none text-center p-2 {{ $status === $st ? 'border border-2' : '' }}">
                    <div class="fs-4 fw-bold" style="color:{{ brand('primary', '#7A0202') }}">{{ (int) $n }}</div>
                    <div class="small text-muted">{{ $label }}</div>
                </a>
            </div>
        @endforeach
    </div>

    <div class="pp-card">
        <form method="GET" action="{{ route('fellowship-index') }}" class="d-flex flex-wrap gap-2 mb-3" role="search">
            @if($status)<input type="hidden" name="status" value="{{ $status }}">@endif
            <label for="fw-q" class="visually-hidden">Search fellows</label>
            <input id="fw-q" type="search" name="q" value="{{ $q }}" class="form-control form-control-sm" style="max-width:340px" placeholder="Name, Fellowship ID, certificate no., mobile…">
            <button class="btn btn-sm btn-brand" type="submit"><i class="bi bi-search" aria-hidden="true"></i> Search</button>
            @if($q !== '' || $status)<a href="{{ route('fellowship-index') }}" class="btn btn-sm btn-link">Clear</a>@endif
        </form>

        @if($fellows->isEmpty())
            <div class="text-center text-muted py-5">
                <i class="bi bi-award fs-1 d-block mb-2" aria-hidden="true"></i>
                {{ $q !== '' || $status ? 'No fellow matches this search.' : 'No fellows yet. Add the first fellow to make the certificate and ID card.' }}
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead><tr><th scope="col">Photo</th><th scope="col">Name</th><th scope="col">Fellowship ID</th><th scope="col">Certificate No.</th><th scope="col">Field</th><th scope="col">Conferred</th><th scope="col">Status</th><th scope="col"><span class="visually-hidden">Actions</span></th></tr></thead>
                    <tbody>
                    @foreach($fellows as $f)
                        <tr>
                            <td>@if($f->photo)<img src="{{ asset('storage/' . $f->photo) }}" alt="" width="36" height="44" style="object-fit:cover;border-radius:4px">@endif</td>
                            <td class="fw-semibold">{{ $f->name }}</td>
                            <td class="text-nowrap">{{ $f->fellow_no }}</td>
                            <td class="text-nowrap">{{ $f->certificate_no }}</td>
                            <td>{{ \Illuminate\Support\Str::limit($f->field, 40) }}</td>
                            <td class="text-nowrap">{{ \Illuminate\Support\Carbon::parse($f->conferred_on)->format('d M Y') }}</td>
                            <td>@if($f->status === 'active')<span class="badge text-bg-success">Active</span>@else<span class="badge text-bg-danger">Revoked</span>@endif</td>
                            <td class="text-nowrap">
                                <a href="{{ route('fellowship-show', $f->id) }}" class="btn btn-sm btn-brand">Certificate &amp; card</a>
                                <a href="{{ route('fellowship-edit', $f->id) }}" class="btn btn-sm btn-outline-secondary" aria-label="Edit {{ $f->name }}"><i class="bi bi-pencil" aria-hidden="true"></i></a>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-3">{{ $fellows->links() }}</div>
        @endif
    </div>
</x-panel-page>
