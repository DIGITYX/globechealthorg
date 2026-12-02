<x-DefaultLayout subheading="My Attendance">
    @php
        $color = fn ($p) => $p === null ? '#888' : ($p < $min ? '#b42318' : '#1d7a3a');
        $badge = ['P' => 'text-bg-success', 'L' => 'text-bg-warning', 'A' => 'text-bg-danger', 'E' => 'text-bg-secondary'];
    @endphp
    <main id="my-att">
        <section class="ma-wrap">
            <div class="card border-0 shadow-sm"><div class="card-body">
                <div class="ma-head">
                    <img src="{{ brand_asset('assets/images/admission-form-header.png') }}" alt="{{ org_name('Globe Allied Healthcare Skill Council') }}" class="ma-head-img" width="1800" height="360">
                    <div class="ma-head-title">MY ATTENDANCE</div>
                </div>
                <x-student-bar />
                <div class="row g-3">
                    <div class="col-lg-4">
                        <div class="ma-box text-center">
                            <div class="ma-ring" style="--p: {{ $overall['pct'] ?? 0 }}; --c: {{ $color($overall['pct']) }}" role="img" aria-label="Overall attendance {{ $overall['pct'] ?? 0 }} percent"><span>{{ $overall['pct'] === null ? '—' : $overall['pct'] . '%' }}</span></div>
                            <div class="mt-2"><strong>{{ $overall['present'] }}</strong> of <strong>{{ $overall['held'] }}</strong> classes attended</div>
                            @if($overall['pct'] !== null && $overall['pct'] < $min)
                                <div class="alert alert-danger small mt-3 mb-0 text-start">Your attendance is below {{ $min }}%. Please attend your classes regularly.</div>
                            @elseif($overall['pct'] !== null)
                                <div class="small text-success mt-2"><i class="bi bi-check-circle me-1"></i>Good — keep it above {{ $min }}%.</div>
                            @endif
                        </div>
                        <div class="ma-box">
                            <h2>By subject</h2>
                            @forelse($bySubject as $subject => $s)
                                <div class="d-flex justify-content-between small mt-2 gap-2"><span>{{ $subject }}</span><strong style="color:{{ $color($s['pct']) }}">{{ $s['pct'] === null ? '—' : $s['pct'] . '%' }}</strong></div>
                                <div class="ma-bar"><span style="width:{{ $s['pct'] ?? 0 }}%;background:{{ $color($s['pct']) }}"></span></div>
                            @empty
                                <p class="small text-muted mb-0">No classes recorded yet.</p>
                            @endforelse
                        </div>
                    </div>
                    <div class="col-lg-8">
                        <div class="ma-box">
                            <h2>Classes</h2>
                            @forelse($rows as $r)
                                <div class="d-flex gap-2 align-items-center py-2 border-top small">
                                    <div class="text-nowrap fw-semibold" style="width:92px">{{ $r['date']->format('d M Y') }}</div>
                                    <div class="flex-grow-1" style="min-width:0"><div>{{ $r['subject'] }} <span class="text-muted">· {{ $r['kind'] }}</span></div>@if($r['topic'])<div class="text-muted" style="overflow-wrap:anywhere">{{ $r['topic'] }}</div>@endif</div>
                                    <span class="badge {{ $badge[$r['status']] ?? 'text-bg-light' }}">{{ $statuses[$r['status']] ?? $r['status'] }}</span>
                                </div>
                            @empty
                                <p class="small text-muted mb-0">Your teachers have not recorded any class yet.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div></div>
        </section>
    </main>
    @section('extracss')
    <style>
        #my-att { background: {{ brand('primary', '#7a0202') }}21; }
        #my-att .ma-wrap { padding: 2.5rem clamp(12px, 4vw, 72px); }
        #my-att .ma-head { text-align: center; margin-bottom: 18px; }
        #my-att .ma-head-img { display: block; margin: 0 auto; width: 100%; max-width: 560px; height: auto; }
        #my-att .ma-head-title { display: inline-block; margin-top: 8px; background: {{ brand('orange', '#F39A2B') }}; color: {{ brand('primary', '#7a0202') }}; font-weight: 800; font-size: 18px; padding: 6px 18px; }
        #my-att .ma-box { border: 1px solid #f0dfc0; border-radius: 14px; padding: 18px; background: #fffdf6; margin-bottom: 14px; }
        #my-att .ma-box h2 { font-size: 18px; font-weight: 800; color: {{ brand('primary', '#7a0202') }}; margin: 0 0 6px; }
        #my-att .ma-ring { --size: 150px; width: var(--size); height: var(--size); border-radius: 50%; margin: 0 auto; display: grid; place-items: center;
            background: conic-gradient(var(--c) calc(var(--p) * 1%), #f1e6c8 0); }
        #my-att .ma-ring span { width: 118px; height: 118px; border-radius: 50%; background: #fffdf6; display: grid; place-items: center; font-size: 30px; font-weight: 800; color: {{ brand('primary', '#7a0202') }}; }
        #my-att .ma-bar { height: 8px; border-radius: 4px; background: #f1e6c8; overflow: hidden; }
        #my-att .ma-bar span { display: block; height: 100%; }
        @media (max-width: 767.98px) { #my-att .ma-wrap { padding: 1rem; } }
    </style>
    @endsection
</x-DefaultLayout>
