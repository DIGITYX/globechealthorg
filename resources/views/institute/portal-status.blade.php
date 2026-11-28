<x-panel-page title="Student portal status" :back="route('center-dashboard')" back-label="Centre dashboard">
    @php
        $fmt = fn ($d) => $d ? $d->format('d M Y') : '—';
        $tabs = ['closed' => 'Closed', 'soon' => 'Closing in 30 days', 'pending' => 'Payment sent', 'all' => 'All students'];
        $link = fn (array $p) => route('institute-portal-status', array_filter(['show' => $show, 'q' => $q] + $p, fn ($v) => $v !== '' && $v !== null));
    @endphp
    <div class="pp-card mb-3 small">
        The student portal is free for the first year after admission. After that each student pays <strong>{{ \App\Services\FeeService::inr($fee) }}</strong> a year to keep it open. A student whose portal is closed can still sign in, but sees only the activation page (results, ID card, classes, exams and learning stay locked until the payment is approved). Please remind these students to renew.
    </div>
    <div class="d-flex flex-wrap gap-2 mb-3" role="tablist">
        @foreach($tabs as $k => $label)
            <a href="{{ route('institute-portal-status', array_filter(['show' => $k, 'q' => $q])) }}" class="btn btn-sm {{ $show === $k ? 'btn-brand' : 'btn-outline-secondary' }}" @if($show === $k) aria-current="page" @endif>{{ $label }} <span class="badge {{ $show === $k ? 'bg-light text-dark' : 'text-bg-secondary' }} ms-1">{{ $counts[$k] }}</span></a>
        @endforeach
    </div>
    <div class="pp-card">
        <div class="d-flex flex-wrap gap-2 align-items-center mb-3">
            <form method="GET" action="{{ route('institute-portal-status') }}" class="d-flex gap-2 me-auto flex-grow-1" style="max-width:420px">
                <input type="hidden" name="show" value="{{ $show }}">
                <label class="visually-hidden" for="ps-q">Search</label>
                <input class="form-control form-control-sm" id="ps-q" name="q" value="{{ $q }}" placeholder="Enrollment no., name or course">
                <button class="btn btn-sm btn-brand" type="submit">Search</button>
            </form>
            <a class="btn btn-sm btn-outline-success" href="{{ $link(['export' => 'csv']) }}"><i class="bi bi-download me-1"></i>Download CSV</a>
        </div>
        @if($rows->isEmpty())
            <p class="text-muted small mb-0">No students in this list.</p>
        @else
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0">
                    <thead><tr><th scope="col">Enrollment no.</th><th scope="col">Name</th><th scope="col">Course</th><th scope="col">Admission</th><th scope="col">Portal</th></tr></thead>
                    <tbody>
                    @foreach($rows as $s)
                        <tr>
                            <td class="text-nowrap">{{ $s['enrollment_no'] }}</td>
                            <td>{{ $s['name'] ?: '—' }}</td>
                            <td class="small">{{ $s['course'] ?: '—' }}</td>
                            <td class="text-nowrap small">{{ $fmt($s['admission']) }}</td>
                            <td class="small">
                                @if(!$s['active'])
                                    <span class="badge text-bg-danger">Closed</span> since {{ $fmt($s['until']?->copy()->addDay()) }}
                                @elseif($s['days_left'] !== null && $s['days_left'] <= 30)
                                    <span class="badge text-bg-warning">Open until {{ $fmt($s['until']) }}</span> {{ $s['days_left'] === 0 ? 'last day today' : $s['days_left'] . ($s['days_left'] === 1 ? ' day' : ' days') . ' left' }}
                                @else
                                    <span class="badge text-bg-success">Open</span> @if($s['until']) until {{ $fmt($s['until']) }} @endif
                                @endif
                                @if($s['pending'])<span class="badge text-bg-info ms-1">Payment sent, waiting</span>@endif
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-between align-items-center small mt-3">
                <span class="text-muted">{{ $total }} {{ $total === 1 ? 'student' : 'students' }}</span>
                @if($pages > 1)
                    <span class="d-flex gap-1">
                        @if($page > 1)<a class="btn btn-sm btn-outline-secondary" href="{{ $link(['page' => $page - 1]) }}">Previous</a>@endif
                        <span class="px-2 py-1">Page {{ $page }} of {{ $pages }}</span>
                        @if($page < $pages)<a class="btn btn-sm btn-outline-secondary" href="{{ $link(['page' => $page + 1]) }}">Next</a>@endif
                    </span>
                @endif
            </div>
        @endif
    </div>
</x-panel-page>
