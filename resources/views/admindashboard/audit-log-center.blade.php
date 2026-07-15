<div class="container-fluid">
    <div class="card border-0 shadow-sm mb-3" style="background-color:#ffcbc8;">
        <div class="card-body">
            <h5 class="main-font fw-bold mb-0 fze text-capitalize"><i class="bi bi-clock-history me-2"></i>center audit log</h5>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover mb-0">
            <thead style="background-color:#ffcbc8;">
                <tr>
                    <th class="text-capitalize fze text-center" style="color:#7a0202; width:80px;">#</th>
                    <th class="text-capitalize fze" style="color:#7a0202;">Date & Time</th>
                    <th class="text-capitalize fze" style="color:#7a0202;">Email</th>
                    <th class="text-capitalize fze" style="color:#7a0202;">Action</th>
                    <th class="text-capitalize fze" style="color:#7a0202;">Reason</th>
                    <th class="text-capitalize fze" style="color:#7a0202;">IP Address</th>
                    <th class="text-capitalize fze" style="color:#7a0202;">User Agent</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                <tr>
                    <td class="text-center fze">{{ $loop->iteration }}</td>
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
                        {{ $log->user_agent ?? '—' }}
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
    <div class="mt-3 d-flex justify-content-center">
        {{ $logs->links() }}
    </div>
</div>
