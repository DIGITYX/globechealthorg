@php
    $S = \App\Http\Controllers\FellowshipController::STATUSES;
    $badge = ['pending' => 'text-bg-warning', 'active' => 'text-bg-success', 'rejected' => 'text-bg-secondary', 'revoked' => 'text-bg-danger'];
@endphp
<x-panel-page title="Fellowship admission" :back="route('center-dashboard')" back-label="Centre dashboard">
    <div class="d-flex flex-wrap gap-2 align-items-center mb-3">
        <a href="{{ route('centre-fellowship-create') }}" class="btn btn-brand btn-sm"><i class="bi bi-person-plus me-1" aria-hidden="true"></i>New fellowship admission</a>
        <span class="ms-auto small text-muted">The Council approves each application; the fee is taken from your wallet at approval. Then print the certificate and ID card here.</span>
    </div>
    <div class="row g-3 mb-3">
        @foreach([['All', $counts->total ?? 0, null], ['Pending', $counts->pending ?? 0, 'pending'], ['Approved', $counts->active ?? 0, 'active'], ['Rejected', $counts->rejected ?? 0, 'rejected']] as [$label, $n, $st])
            <div class="col-6 col-md-2">
                <a href="{{ route('centre-fellowship-index', array_filter(['status' => $st])) }}" class="pp-card d-block text-decoration-none text-center p-2 {{ $status === $st ? 'border border-2 border-danger' : '' }}" @if($status === $st) aria-current="page" @endif>
                    <div class="fs-4 fw-bold" style="color:{{ brand('primary', '#7A0202') }}">{{ (int) $n }}</div>
                    <div class="small text-muted">{{ $label }}</div>
                </a>
            </div>
        @endforeach
    </div>
    <div class="pp-card">
        <form method="GET" action="{{ route('centre-fellowship-index') }}" class="d-flex flex-wrap gap-2 mb-3" role="search">
            @if($status)<input type="hidden" name="status" value="{{ $status }}">@endif
            <label for="cf-q" class="visually-hidden">Search</label>
            <input id="cf-q" type="search" name="q" value="{{ $q }}" class="form-control form-control-sm" style="max-width:300px" placeholder="Name, application no., mobile…">
            <button class="btn btn-sm btn-brand" type="submit"><i class="bi bi-search" aria-hidden="true"></i> Search</button>
        </form>
        @if($fellows->isEmpty())
            <div class="text-center text-muted py-5"><i class="bi bi-award fs-1 d-block mb-2" aria-hidden="true"></i>{{ $q !== '' || $status ? 'Nothing matches.' : 'No fellowship admissions yet.' }}</div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead><tr><th scope="col">Name</th><th scope="col">Application no.</th><th scope="col">Fellowship</th><th scope="col">Fee</th><th scope="col">Status</th><th scope="col"><span class="visually-hidden">Open</span></th></tr></thead>
                    <tbody>
                    @foreach($fellows as $f)
                        <tr>
                            <td class="fw-semibold">{{ $f->name }}<div class="small text-muted fw-normal">{{ $f->mobile }}</div></td>
                            <td class="small text-nowrap">{{ $f->application_no }}@if($f->fellow_no)<div class="fw-semibold">{{ $f->fellow_no }}</div>@endif</td>
                            <td class="small">{{ \Illuminate\Support\Str::limit($f->fellowship_course, 40) }}</td>
                            <td class="small text-nowrap">₹{{ number_format((float) $f->fee_amount, 2) }}</td>
                            <td><span class="badge {{ $badge[$f->status] ?? 'text-bg-light' }}">{{ $S[$f->status] ?? $f->status }}</span></td>
                            <td><a href="{{ route('centre-fellowship-show', $f->id) }}" class="btn btn-sm btn-brand">{{ \App\Support\Fellowship::issued($f) ? 'Certificate & card' : 'Open' }}</a></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-3">{{ $fellows->links() }}</div>
        @endif
    </div>
</x-panel-page>
