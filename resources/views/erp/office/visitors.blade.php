<x-panel-page title="ERP — Visitor register">
    @php($ist = fn ($v) => $v ? \Illuminate\Support\Carbon::parse($v, 'UTC')->tz('Asia/Kolkata')->format('h:i A') : '')
    @if(session('visitor_slip'))
        <div class="alert alert-info py-2"><a href="{{ route('erp-visitor-slip', session('visitor_slip')) }}" target="_blank" rel="noopener"><i class="bi bi-printer me-1"></i>Print the visitor slip</a></div>
    @endif
    <div class="row g-3 mb-3">
        @foreach([['Inside now', $stats['inside'], 'person-check'], ['Visits today', $stats['today'], 'door-open'], ['Expected today', $stats['expected'], 'calendar-event'], ['People this month', $stats['month'], 'people']] as [$l, $n, $i])
            <div class="col-6 col-md-3"><div class="pp-card py-3"><div class="small text-muted"><i class="bi bi-{{ $i }} me-1"></i>{{ $l }}</div><div class="fs-4 fw-bold">{{ $n }}</div></div></div>
        @endforeach
    </div>
    <div class="row g-3">
        <div class="col-lg-4">
            <div class="pp-card">
                <h2>New visitor</h2>
                <form method="POST" action="{{ route('erp-visitor-store') }}" class="row g-2">
                    @csrf
                    <div class="col-12"><label class="form-label small mb-0" for="vn">Name</label><input class="form-control form-control-sm" id="vn" name="name" value="{{ old('name') }}" required maxlength="120"></div>
                    <div class="col-6"><label class="form-label small mb-0" for="vp">Mobile (optional)</label><input class="form-control form-control-sm" id="vp" name="phone" value="{{ old('phone') }}" inputmode="tel" maxlength="16"></div>
                    <div class="col-6"><label class="form-label small mb-0" for="vc">People</label><input type="number" class="form-control form-control-sm" id="vc" name="people" value="{{ old('people', 1) }}" min="1" max="50"></div>
                    <div class="col-12"><label class="form-label small mb-0" for="vf">Coming from</label><input class="form-control form-control-sm" id="vf" name="coming_from" value="{{ old('coming_from') }}" maxlength="150" placeholder="Town / company / school"></div>
                    <div class="col-6"><label class="form-label small mb-0" for="vpu">Purpose</label><select class="form-select form-select-sm" id="vpu" name="purpose">@foreach($purposes as $k => $l)<option value="{{ $k }}" @selected(old('purpose') === $k)>{{ $l }}</option>@endforeach</select></div>
                    <div class="col-6"><label class="form-label small mb-0" for="vm">To meet</label><input class="form-control form-control-sm" id="vm" name="to_meet" value="{{ old('to_meet') }}" maxlength="120"></div>
                    <div class="col-6"><label class="form-label small mb-0" for="vi">ID seen</label><select class="form-select form-select-sm" id="vi" name="id_seen">@foreach($idTypes as $k => $l)<option value="{{ $k }}" @selected(old('id_seen') === $k)>{{ $l }}</option>@endforeach</select></div>
                    <div class="col-6"><label class="form-label small mb-0" for="ve">Expected on (leave empty if here now)</label><input type="date" class="form-control form-control-sm" id="ve" name="expected_on" value="{{ old('expected_on') }}" min="{{ $today }}"></div>
                    <div class="col-12"><label class="form-label small mb-0" for="vno">Note</label><input class="form-control form-control-sm" id="vno" name="note" value="{{ old('note') }}" maxlength="300"></div>
                    <div class="col-12"><button class="btn btn-sm btn-brand" type="submit"><i class="bi bi-box-arrow-in-right me-1"></i>Save</button></div>
                    <div class="col-12 small text-muted">Only the type of ID is noted, never its number. Mobile numbers are removed automatically after {{ \App\Http\Controllers\ErpOfficeController::PHONE_KEEP_DAYS }} days.</div>
                </form>
            </div>
            <div class="pp-card mt-3">
                <h2>Download</h2>
                <form method="GET" action="{{ route('erp-visitors-export') }}" class="row g-2 align-items-end" target="_blank">
                    <div class="col-6"><label class="form-label small mb-0" for="xf">From</label><input type="date" class="form-control form-control-sm" id="xf" name="from" value="{{ \Illuminate\Support\Carbon::today('Asia/Kolkata')->startOfMonth()->toDateString() }}"></div>
                    <div class="col-6"><label class="form-label small mb-0" for="xt">To</label><input type="date" class="form-control form-control-sm" id="xt" name="to" value="{{ $today }}"></div>
                    <div class="col-12"><button class="btn btn-sm btn-outline-secondary" type="submit"><i class="bi bi-download me-1"></i>CSV</button></div>
                </form>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="pp-card">
                <form method="GET" action="{{ route('erp-visitors') }}" class="d-flex flex-wrap gap-2 align-items-end mb-3">
                    <div><label class="form-label small mb-0" for="vd">Day</label><input type="date" class="form-control form-control-sm" id="vd" name="date" value="{{ $day->toDateString() }}"></div>
                    <div class="flex-grow-1"><label class="form-label small mb-0" for="vq">Search (all days)</label><input class="form-control form-control-sm" id="vq" name="q" value="{{ $q }}" placeholder="Name, mobile, pass no., person met"></div>
                    <button class="btn btn-sm btn-brand" type="submit">Show</button>
                </form>
                <h2 class="h6">{{ $q !== '' ? 'Search results' : $day->format('l, d M Y') }}</h2>
                <div class="table-responsive">
                    <table class="table table-sm align-middle mb-0">
                        <thead><tr><th>Pass</th><th>Visitor</th><th>Purpose / to meet</th><th>In</th><th>Out</th><th></th></tr></thead>
                        <tbody>
                        @forelse($list as $v)
                            <tr class="{{ $v->status === 'cancelled' ? 'text-muted' : '' }}">
                                <td class="small">{{ $v->pass_no }}@if($q !== '')<div class="text-muted">{{ \Illuminate\Support\Carbon::parse($v->visit_date)->format('d M Y') }}</div>@endif</td>
                                <td><strong>{{ $v->name }}</strong>@if($v->people > 1) <span class="badge text-bg-light">+{{ $v->people - 1 }}</span>@endif<div class="small text-muted">{{ collect([$v->phone, $v->coming_from])->filter()->implode(' · ') }}</div></td>
                                <td class="small">{{ $purposes[$v->purpose] ?? $v->purpose }}@if($v->to_meet)<div class="text-muted">{{ $v->to_meet }}</div>@endif</td>
                                <td class="small">@if($v->status === 'expected')<span class="badge text-bg-info">Expected</span>@elseif($v->status === 'cancelled')<span class="badge text-bg-secondary">Cancelled</span>@else{{ $ist($v->in_at) }}@endif</td>
                                <td class="small">@if($v->status === 'in')<span class="badge text-bg-success">Inside</span>@else{{ $ist($v->out_at) }}@endif</td>
                                <td class="text-end text-nowrap">
                                    @if($v->status === 'expected')
                                        <form method="POST" action="{{ route('erp-visitor-status', $v->id) }}" class="d-inline">@csrf<input type="hidden" name="to" value="in"><button class="btn btn-sm btn-success" type="submit">Check in</button></form>
                                        <form method="POST" action="{{ route('erp-visitor-status', $v->id) }}" class="d-inline">@csrf<input type="hidden" name="to" value="cancelled"><button class="btn btn-sm btn-outline-secondary" type="submit" title="Cancel">✕</button></form>
                                    @elseif($v->status === 'in')
                                        <form method="POST" action="{{ route('erp-visitor-status', $v->id) }}" class="d-inline">@csrf<input type="hidden" name="to" value="out"><button class="btn btn-sm btn-outline-danger" type="submit">Check out</button></form>
                                    @endif
                                    <a class="btn btn-sm btn-outline-secondary" href="{{ route('erp-visitor-slip', $v->id) }}" target="_blank" rel="noopener" title="Print slip"><i class="bi bi-printer"></i></a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-muted small">No visitors.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-panel-page>
