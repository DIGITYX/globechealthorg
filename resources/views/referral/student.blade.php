<x-DefaultLayout subheading="Refer a Friend">
    @php
        $inr = fn ($v) => \App\Services\FeeService::inr($v);
        $share = ('Join ' . org_name('Globe Allied Healthcare Skill Council') . '. Apply online with my referral code ') . $student['enrollment_no'] . ': ' . $link;
    @endphp
    <main id="refer">
        <section class="rf-wrap">
            <div class="card border-0 shadow-sm"><div class="card-body">
                <div class="rf-head">
                    <img src="{{ brand_asset('assets/images/admission-form-header.png') }}" alt="{{ org_name('Globe Allied Healthcare Skill Council') }}" class="rf-head-img" width="1800" height="360">
                    <div class="rf-head-title">REFER A FRIEND</div>
                </div>
                <x-student-bar />

                <div class="row g-3">
                    <div class="col-lg-7">
                        <div class="rf-box rf-hero">
                            <h2><i class="bi bi-gift me-1"></i>Earn for every friend who joins</h2>
                            <p class="mb-3">Share your code. When your friend takes admission and is enrolled, you get the referral amount for their course.</p>
                            <div class="rf-code-label">Your referral code</div>
                            <div class="d-flex flex-wrap gap-2 align-items-center mb-3">
                                <span class="rf-code" id="rf-code">{{ $student['enrollment_no'] }}</span>
                                <button type="button" class="btn btn-sm btn-light rf-copy" data-copy="{{ $student['enrollment_no'] }}"><i class="bi bi-clipboard me-1"></i>Copy code</button>
                            </div>
                            <label class="rf-code-label" for="rf-link">Your admission link</label>
                            <div class="input-group mb-3">
                                <input class="form-control" id="rf-link" value="{{ $link }}" readonly>
                                <button type="button" class="btn btn-light rf-copy" data-copy="{{ $link }}"><i class="bi bi-clipboard"></i><span class="visually-hidden">Copy link</span></button>
                            </div>
                            <a class="btn btn-success fw-bold" href="https://wa.me/?text={{ rawurlencode($share) }}" target="_blank" rel="noopener"><i class="bi bi-whatsapp me-1"></i>Share on WhatsApp</a>
                            <span class="rf-copied small ms-2" role="status" aria-live="polite"></span>
                        </div>
                        <div class="rf-box">
                            <h2><i class="bi bi-people me-1"></i>My referrals</h2>
                            @forelse($rows as $r)
                                <div class="rf-item">
                                    <div class="flex-grow-1">
                                        <div class="fw-bold">{{ $r->referred_name ?: 'Friend' }}</div>
                                        <div class="small text-muted">{{ $r->course_name ?: '—' }} · {{ \Illuminate\Support\Carbon::parse($r->created_at)->format('d M Y') }}</div>
                                        @if($r->status === 'pending')<div class="small text-muted">{{ $r->enrolled ? 'Enrolled — the office will approve your reward.' : (($r->app_rejected ?? false) ? 'The admission was not approved.' : 'Waiting for the admission to be approved.') }}</div>@endif
                                        @if($r->status === 'rejected' && $r->note)<div class="small text-danger">{{ $r->note }}</div>@endif
                                    </div>
                                    <div class="text-end">
                                        <span class="rf-st rf-st-{{ $r->status }}">{{ $statuses[$r->status] ?? $r->status }}</span>
                                        @if(in_array($r->status, ['approved', 'paid'], true))<div class="fw-bold mt-1">{{ $inr($r->amount) }}</div>@endif
                                    </div>
                                </div>
                            @empty
                                <p class="small text-muted mb-0">No referrals yet. Share your code with friends who want to study healthcare.</p>
                            @endforelse
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="row g-2 mb-3">
                            <div class="col-4"><div class="rf-k"><div class="v">{{ $totals['count'] }}</div><div class="l">Referred</div></div></div>
                            <div class="col-4"><div class="rf-k"><div class="v">{{ $inr($totals['earned']) }}</div><div class="l">Earned</div></div></div>
                            <div class="col-4"><div class="rf-k"><div class="v">{{ $inr($totals['paid']) }}</div><div class="l">Paid to you</div></div></div>
                        </div>
                        <div class="rf-box">
                            <h2><i class="bi bi-currency-rupee me-1"></i>Reward per course</h2>
                            @forelse($rates as $rate)
                                <div class="d-flex justify-content-between gap-2 py-2 border-top small"><span>{{ $rate->course_name }}</span><strong class="text-nowrap">{{ $inr($rate->amount) }}</strong></div>
                            @empty
                                <p class="small text-muted mb-0">The reward amounts will be shown here soon.</p>
                            @endforelse
                        </div>
                        <div class="rf-box small">
                            <h2 class="h6">How it works</h2>
                            <ol class="mb-0 rf-steps">
                                <li>Your friend applies online with your link, or gives your code at the office or study centre.</li>
                                <li>When the admission is approved and the friend is enrolled, the office approves your reward.</li>
                                <li>The office pays you (cash, UPI or bank) and it shows here as Paid.</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div></div>
        </section>
    </main>
    @section('extracss')
    <style>
        #refer { background: {{ brand('primary', '#7a0202') }}21; }
        #refer .rf-wrap { padding: 2.5rem clamp(12px, 4vw, 72px); }
        #refer .rf-head { text-align: center; margin-bottom: 18px; }
        #refer .rf-head-img { display: block; margin: 0 auto; width: 100%; max-width: 560px; height: auto; }
        #refer .rf-head-title { display: inline-block; margin-top: 8px; background: {{ brand('orange', '#F39A2B') }}; color: {{ brand('primary', '#7a0202') }}; font-weight: 800; font-size: 18px; padding: 6px 18px; }
        #refer .rf-box { border: 1px solid #f0dfc0; border-radius: 14px; padding: 18px; background: #fffdf6; margin-bottom: 14px; }
        #refer .rf-box h2 { font-size: 18px; font-weight: 800; color: {{ brand('primary', '#7a0202') }}; margin: 0 0 10px; }
        #refer .rf-hero { background: linear-gradient(135deg, {{ brand('primary', '#7a0202') }}, #a8251b); color: #fff; border: 0; }
        #refer .rf-hero h2 { color: {{ brand('accent', '#FBD13A') }}; }
        #refer .rf-code-label { font-size: 12px; text-transform: uppercase; letter-spacing: .05em; color: #ffe9a8; font-weight: 700; display: block; margin-bottom: 4px; }
        #refer .rf-code { font-size: 26px; font-weight: 800; letter-spacing: .06em; background: #fff; color: {{ brand('primary', '#7a0202') }}; border-radius: 10px; padding: 4px 14px; word-break: break-all; }
        #refer .rf-k { background: #fff; border: 1px solid #f0dfc0; border-radius: 12px; padding: 12px 8px; text-align: center; height: 100%; }
        #refer .rf-k .v { font-size: 18px; font-weight: 800; color: {{ brand('primary', '#7a0202') }}; word-break: break-word; }
        #refer .rf-k .l { font-size: 12px; color: #6b6b6b; }
        #refer .rf-item { display: flex; gap: 12px; padding: 12px 0; border-top: 1px solid #f0dfc0; }
        #refer .rf-item:first-of-type { border-top: 0; }
        #refer .rf-st { font-size: 12px; font-weight: 700; border-radius: 20px; padding: 3px 10px; white-space: nowrap; display: inline-block; }
        #refer .rf-st-pending { background: #fff1d6; color: #8a5a00; }
        #refer .rf-st-approved { background: #e3efff; color: #1d4f91; }
        #refer .rf-st-paid { background: #dff3e4; color: #1b6f1b; }
        #refer .rf-st-rejected { background: #ececec; color: #555; }
        #refer .rf-copied { color: {{ brand('accent', '#FBD13A') }}; }
        #refer .rf-steps { list-style: decimal; padding-left: 1.2rem; }
        #refer .rf-steps li { margin-bottom: 4px; }
        @media (max-width: 767.98px) { #refer .rf-wrap { padding: 1rem; } #refer .rf-code { font-size: 20px; } }
    </style>
    @endsection
    @section('extrajs')
    <script>
        document.querySelectorAll('#refer .rf-copy').forEach(function (b) {
            b.addEventListener('click', function () {
                var t = b.getAttribute('data-copy'), out = document.querySelector('#refer .rf-copied');
                (navigator.clipboard ? navigator.clipboard.writeText(t) : Promise.reject()).then(function () { out.textContent = 'Copied!'; }, function () { out.textContent = 'Select and copy: ' + t; });
            });
        });
    </script>
    @endsection
</x-DefaultLayout>
