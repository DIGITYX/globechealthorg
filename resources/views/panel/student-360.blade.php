<x-panel-page :title="'Student 360 — ' . ($name ?: $enrollment)" :back="$back" :back-label="$actor['type'] === 'admin' ? 'Admin panel' : 'Centre dashboard'">
@php
    $hide = '/(password|token|otp|remember|_img$|_image$|profile|aadhaar|adhaar|document|screenshot|signature|_pdf$|^id$)/i';
    $fields = collect((array) $row)->filter(fn ($v, $k) => $v !== null && trim((string) $v) !== '' && !preg_match($hide, $k));
    $label = fn ($k) => ucwords(trim(str_replace(['online_applicant_', 'applicant_', 'old_', '_'], ['', '', '', ' '], $k)));
    $inr = fn ($v) => \App\Services\FeeService::inr($v);
    $p = $portal ?? [];
@endphp
<style>
    .s3-card { background:#fff; border-radius:14px; box-shadow:0 6px 18px rgba(0,0,0,.06); padding:16px 18px; height:100%; }
    .s3-card h2 { font-size:1rem; font-weight:700; margin-bottom:.75rem; }
    .s3-pill { display:inline-block; padding:.2rem .6rem; border-radius:999px; font-size:.75rem; font-weight:600; }
    .s3-kv dt { font-weight:500; color:#6c757d; font-size:.8rem; }
    .s3-kv dd { margin-bottom:.4rem; }
</style>

<div class="s3-card mb-3">
    <div class="d-flex flex-wrap gap-3 align-items-center">
        <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width:56px;height:56px;background:{{ brand('primary', '#7A0202') }};color:{{ brand('accent', '#FBD13A') }};font-size:1.4rem">{{ mb_strtoupper(mb_substr($name ?: '?', 0, 1)) }}</div>
        <div class="flex-grow-1">
            <div class="fs-5 fw-bold">{{ $name ?: '(no name)' }}</div>
            <div class="text-muted small">{{ $enrollment }} · {{ $sourceLabel }}</div>
            <div class="small">{{ implode(' · ', array_filter([$profile['course'] ?? null, $profile['session'] ?? null, $profile['batch_month'] ?? null, $profile['institute'] ?? null])) }}</div>
        </div>
        <div class="text-end">
            @if(!empty($p))
                <span class="s3-pill {{ ($p['active'] ?? false) ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }}">Portal {{ ($p['active'] ?? false) ? 'active' : 'not active' }}</span>
                @if(!empty($p['until']))<div class="small text-muted mt-1">until {{ \Illuminate\Support\Carbon::parse($p['until'])->format('d M Y') }}</div>@endif
            @endif
            @if($app)<div class="mt-1"><span class="s3-pill bg-info-subtle text-info"><i class="bi bi-phone"></i> Signed in on the app</span></div>@endif
            <div class="mt-2">@include('whatsapp._send', ['kind' => 'student', 'source' => $source, 'enrollment' => $enrollment, 'templates' => \App\Support\WhatsApp::templates('student')])</div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-5">
        <div class="s3-card">
            <h2><i class="bi bi-person-vcard me-1"></i>Record</h2>
            <dl class="s3-kv row mb-0">
                @foreach($fields as $k => $v)
                    <dt class="col-5">{{ $label($k) }}</dt><dd class="col-7 text-break">{{ \Illuminate\Support\Str::limit((string) $v, 120) }}</dd>
                @endforeach
            </dl>
            <p class="small text-muted mt-2 mb-0">Photos and documents are not shown here; open them from the student list.</p>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="row g-3">
            <div class="col-12">
                <div class="s3-card">
                    <h2><i class="bi bi-receipt me-1"></i>Fees</h2>
                    @if($fees)
                        <div class="row text-center g-2 mb-2">
                            <div class="col"><div class="fw-bold">{{ $inr($fees['charges']) }}</div><div class="small text-muted">Total</div></div>
                            <div class="col"><div class="fw-bold text-success">{{ $inr($fees['paid']) }}</div><div class="small text-muted">Paid</div></div>
                            <div class="col"><div class="fw-bold {{ $fees['overdue'] > 0 ? 'text-danger' : '' }}">{{ $inr($fees['balance']) }}</div><div class="small text-muted">Balance{{ $fees['overdue'] > 0 ? ' (overdue ' . $inr($fees['overdue']) . ')' : '' }}</div></div>
                        </div>
                        @if($actor['type'] === 'admin' && \Illuminate\Support\Facades\Route::has('erp-fee-account'))
                            <a class="btn btn-sm btn-outline-secondary" href="{{ route('erp-fee-account', $account->id) }}">Open fee account</a>
                        @endif
                    @else
                        <p class="text-muted mb-0">No ERP fee account yet.</p>
                    @endif
                </div>
            </div>
            <div class="col-md-6">
                <div class="s3-card">
                    <h2><i class="bi bi-collection-play me-1"></i>Learning (LMS)</h2>
                    @forelse($learning as $l)
                        <div class="mb-2"><div class="small fw-semibold">{{ $l->title }}</div>
                            <div class="small text-muted">{{ (int) $l->done }} lessons done · {{ (int) $l->opened }} opened · last {{ \Illuminate\Support\Carbon::parse($l->last, 'UTC')->tz('Asia/Kolkata')->format('d M Y') }}</div></div>
                    @empty
                        <p class="text-muted mb-0">Has not opened My Learning yet.</p>
                    @endforelse
                </div>
            </div>
            <div class="col-md-6">
                <div class="s3-card">
                    <h2><i class="bi bi-camera-video me-1"></i>Online classes</h2>
                    @forelse($classes as $c)
                        <div class="small mb-1">{{ \Illuminate\Support\Carbon::parse($c->starts_at, 'UTC')->tz('Asia/Kolkata')->format('d M, h:i A') }} — {{ $c->title }}
                            <span class="text-muted">({{ $c->status ?: 'joined' }}{{ $c->join_count > 1 ? ', ' . $c->join_count . '×' : '' }})</span></div>
                    @empty
                        <p class="text-muted mb-0">No class joined.</p>
                    @endforelse
                </div>
            </div>
            <div class="col-md-6">
                <div class="s3-card">
                    <h2><i class="bi bi-laptop me-1"></i>Online exams</h2>
                    @forelse($exams as $e)
                        <div class="small mb-1">Exam #{{ $e->exam_id }} · attempt {{ $e->attempt_no }} · {{ $e->status }}
                            @if($e->final_score !== null)<span class="fw-semibold"> · score {{ $e->final_score }}</span>@endif</div>
                    @empty
                        <p class="text-muted mb-0">No online exam attempt.</p>
                    @endforelse
                </div>
            </div>
            <div class="col-md-6">
                <div class="s3-card">
                    <h2><i class="bi bi-patch-check me-1"></i>Documents issued</h2>
                    @forelse($documents as $d)
                        <div class="small mb-1">{{ ucwords(str_replace('_', ' ', $d->document_type)) }} · {{ $d->serial_no }}
                            <span class="text-muted">{{ $d->revoked_at ? '(revoked)' : '' }}</span></div>
                    @empty
                        <p class="text-muted mb-0">No QR document issued yet.</p>
                    @endforelse
                </div>
            </div>
            <div class="col-12">
                <div class="s3-card">
                    <h2><i class="bi bi-shield-lock me-1"></i>Sign-in</h2>
                    <div class="small">Website: {{ $device ? 'last signed in on ' . $device->device . ' — ' . \Illuminate\Support\Carbon::parse($device->signed_in_at, 'UTC')->tz('Asia/Kolkata')->format('d M Y, h:i A') . ' (' . $device->sign_ins . ' sign-ins)' : 'never signed in since the single-device rule' }}</div>
                    <div class="small">Mobile app: {{ $app ? $app->device . ', last used ' . ($app->last_used_at ? \Illuminate\Support\Carbon::parse($app->last_used_at, 'UTC')->tz('Asia/Kolkata')->format('d M Y, h:i A') : '—') : 'not signed in' }}</div>
                    @if($app && $actor['type'] === 'admin')
                        <form method="POST" action="{{ route('admin-app-signins-revoke', $app->id) }}" class="mt-2" onsubmit="return confirm('Sign this student out of the mobile app?')">@csrf
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-box-arrow-right me-1"></i>Sign out of the app</button></form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
</x-panel-page>
