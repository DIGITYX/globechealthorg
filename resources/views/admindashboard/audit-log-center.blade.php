<div class="container-fluid">
    <div class="card border-0 shadow-sm mb-3" style="background-color:#ffcbc8;">
        <div class="card-body">
            <h5 class="main-font fw-bold mb-0 fze text-capitalize"><i class="bi bi-clock-history me-2"></i>center audit log</h5>
        </div>
    </div>

    {{-- Filters --}}
    <div class="row mb-3" id="audit-log-center-filters">
        <div class="col-md-3">
            <label class="form-label fze main-font text-capitalize">action</label>
            <select class="form-select shadow-none fze main-font audit-log-filter-c" data-filter="action">
                <option value="">-- All Actions --</option>
                <option value="center.login.success">Login Success</option>
                <option value="center.login.failed">Login Failed</option>
                <option value="center.logout">Logout</option>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label fze main-font text-capitalize">email</label>
            <input type="text" class="form-control shadow-none fze main-font audit-log-filter-c" data-filter="email" placeholder="Search email...">
        </div>
        <div class="col-md-3">
            <label class="form-label fze main-font text-capitalize">from date</label>
            <input type="date" class="form-control shadow-none fze main-font audit-log-filter-c" data-filter="date_from">
        </div>
        <div class="col-md-3">
            <label class="form-label fze main-font text-capitalize">to date</label>
            <input type="date" class="form-control shadow-none fze main-font audit-log-filter-c" data-filter="date_to">
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover mb-0">
            <thead style="background-color:#ffcbc8;">
                <tr>
                    <th class="text-capitalize fze text-center" style="color:{{ brand('primary', '#7a0202') }}; width:80px;">#</th>
                    <th class="text-capitalize fze" style="color:{{ brand('primary', '#7a0202') }};">Date & Time</th>
                    <th class="text-capitalize fze" style="color:{{ brand('primary', '#7a0202') }};">Email</th>
                    <th class="text-capitalize fze" style="color:{{ brand('primary', '#7a0202') }};">Action</th>
                    <th class="text-capitalize fze" style="color:{{ brand('primary', '#7a0202') }};">Reason</th>
                    <th class="text-capitalize fze" style="color:{{ brand('primary', '#7a0202') }};">IP Address</th>
                    <th class="text-capitalize fze" style="color:{{ brand('primary', '#7a0202') }};">User Agent</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                <tr>
                    <td class="text-center fze">{{ $logs->firstItem() + $loop->index }}</td>
                    <td class="fze">{{ $log->created_at ? $log->created_at->format('d/m/Y h:i A') : '—' }}</td>
                    <td class="fze">{{ $log->email ?? '—' }}</td>
                    <td class="fze">
                        <span class="badge bg-{{ strpos($log->action, 'success') !== false ? 'success' : (strpos($log->action, 'failed') !== false ? 'danger' : 'secondary') }} bg-opacity-75 text-capitalize">
                            {{ $log->action }}
                        </span>
                    </td>
                    <td class="fze">
                        @php $reason = $log->meta['reason'] ?? null; @endphp
                        @if($reason)
                            <span class="badge bg-info bg-opacity-75 text-capitalize fze" style="font-size:12px;">{{ $reason }}</span>
                        @else
                            <span class="text-muted fze" style="font-size:12px;">—</span>
                        @endif
                    </td>
                    <td class="fze">{{ $log->ip_address }}</td>
                    <td class="fze" style="max-width:300px;" title="{{ $log->user_agent ?? '' }}">
                        {{ Str::limit($log->user_agent, 50) ?? '—' }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center fze text-muted">No audit logs found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3 d-flex justify-content-center pagination-links">
        {{ $logs->appends(request()->query())->links('vendor.pagination.admin-audit') }}
    </div>
</div>
