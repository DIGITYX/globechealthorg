@php
    $S = \App\Http\Controllers\FellowshipController::STATUSES;
    $badge = ['pending' => 'text-bg-warning', 'active' => 'text-bg-success', 'rejected' => 'text-bg-secondary', 'revoked' => 'text-bg-danger'];
    $src = \App\Support\Fellowship::SOURCES;
@endphp
<x-panel-page title="Fellowship — Admissions & fellows" :back="route('admindashboard')" back-label="Admin panel">
    <div class="d-flex flex-wrap gap-2 align-items-center mb-3">
        <a href="{{ route('fellowship-create') }}" class="btn btn-brand btn-sm"><i class="bi bi-person-plus me-1" aria-hidden="true"></i>Admin entry (add fellow)</a>
        <a href="{{ route('fellowship-settings') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-gear me-1" aria-hidden="true"></i>Certificate &amp; card settings</a>
        <span class="ms-auto small text-muted">Online and centre applications wait in Pending. Fellows get a certificate and ID card only (no marksheet).</span>
    </div>

    <div class="row g-3 mb-3">
        @foreach([['All', $counts->total ?? 0, null], ['Pending', $counts->pending ?? 0, 'pending'], ['Approved', $counts->active ?? 0, 'active'], ['Rejected', $counts->rejected ?? 0, 'rejected'], ['Revoked', $counts->revoked ?? 0, 'revoked']] as [$label, $n, $st])
            <div class="col-6 col-md-2">
                <a href="{{ route('fellowship-index', array_filter(['status' => $st, 'source' => $source, 'q' => $q])) }}" class="pp-card d-block text-decoration-none text-center p-2 {{ $status === $st ? 'border border-2 border-danger' : '' }}" @if($status === $st) aria-current="page" @endif>
                    <div class="fs-4 fw-bold" style="color:{{ $st === 'pending' && $n > 0 ? '#b35c00' : brand('primary', '#7A0202') }}">{{ (int) $n }}</div>
                    <div class="small text-muted">{{ $label }}</div>
                </a>
            </div>
        @endforeach
    </div>

    <div class="pp-card">
        <form method="GET" action="{{ route('fellowship-index') }}" class="d-flex flex-wrap gap-2 mb-3" role="search">
            @if($status)<input type="hidden" name="status" value="{{ $status }}">@endif
            <label for="fw-q" class="visually-hidden">Search</label>
            <input id="fw-q" type="search" name="q" value="{{ $q }}" class="form-control form-control-sm" style="max-width:320px" placeholder="Name, application no., Fellowship ID, centre, mobile…">
            <label for="fw-src" class="visually-hidden">Came from</label>
            <select id="fw-src" name="source" class="form-select form-select-sm" style="max-width:170px">
                <option value="">All ways in</option>
                @foreach($src as $k => $l)<option value="{{ $k }}" @selected($source === $k)>{{ $l }}</option>@endforeach
            </select>
            <button class="btn btn-sm btn-brand" type="submit"><i class="bi bi-search" aria-hidden="true"></i> Search</button>
            @if($q !== '' || $status || $source)<a href="{{ route('fellowship-index') }}" class="btn btn-sm btn-link">Clear</a>@endif
        </form>

        @if($fellows->isEmpty())
            <div class="text-center text-muted py-5">
                <i class="bi bi-award fs-1 d-block mb-2" aria-hidden="true"></i>
                {{ $q !== '' || $status || $source ? 'Nothing matches this search.' : 'No fellowship applications yet.' }}
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead><tr><th scope="col">Photo</th><th scope="col">Name</th><th scope="col">Came from</th><th scope="col">Application / Fellowship ID</th><th scope="col">Fellowship</th><th scope="col">Date</th><th scope="col">Status</th><th scope="col"><span class="visually-hidden">Open</span></th></tr></thead>
                    <tbody>
                    @foreach($fellows as $f)
                        <tr>
                            <td>@if($f->photo)<img src="{{ asset('storage/' . $f->photo) }}" alt="" width="36" height="44" style="object-fit:cover;border-radius:4px">@endif</td>
                            <td class="fw-semibold">{{ $f->name }}<div class="small text-muted fw-normal">{{ $f->mobile }}</div></td>
                            <td>{{ $src[$f->source] ?? $f->source }}@if($f->institute_name)<div class="small text-muted">{{ \Illuminate\Support\Str::limit($f->institute_name, 30) }}</div>@endif</td>
                            <td class="text-nowrap small">{{ $f->application_no }}@if($f->fellow_no)<div class="fw-semibold">{{ $f->fellow_no }}</div>@endif</td>
                            <td class="small">{{ \Illuminate\Support\Str::limit($f->fellowship_course ?: $f->field, 40) }}</td>
                            <td class="text-nowrap small">{{ \Illuminate\Support\Carbon::parse($f->conferred_on ?: $f->created_at)->format('d M Y') }}</td>
                            <td><span class="badge {{ $badge[$f->status] ?? 'text-bg-light' }}">{{ $S[$f->status] ?? $f->status }}</span></td>
                            <td class="text-nowrap">
                                <a href="{{ route('fellowship-show', $f->id) }}" class="btn btn-sm btn-brand">{{ $f->status === 'pending' ? 'Review' : 'Open' }}</a>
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
