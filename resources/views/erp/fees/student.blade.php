<x-DefaultLayout subheading="My Fees">
    @php
        $inr = fn ($v) => \App\Services\FeeService::inr($v);
        $badge = ['paid' => 'text-bg-success', 'part' => 'text-bg-warning', 'overdue' => 'text-bg-danger', 'due' => 'text-bg-light border'];
        $label = ['paid' => 'Paid', 'part' => 'Part paid', 'overdue' => 'Overdue', 'due' => 'Due'];
    @endphp
    <main id="my-fees">
        <section class="mf-wrap">
            <div class="card border-0 shadow-sm"><div class="card-body">
                <div class="mf-head">
                    <img src="{{ brand_asset('assets/images/admission-form-header.png') }}" alt="{{ org_name('Globe Allied Healthcare Skill Council') }}" class="mf-head-img" width="1800" height="360">
                    <div class="mf-head-title">MY FEES</div>
                </div>
                <x-student-bar />
                @if(!$a)
                    <div class="mf-box text-center"><h2>No fee account yet</h2><p class="small text-muted mb-0">Your fee details will appear here once the office sets them up. For questions call {{ org_contact('phone', '+91 9432 719 713') }}.</p></div>
                @else
                    <div class="mf-kpis">
                        <div><span>Total fees</span><strong>{{ $inr($s['charges']) }}</strong></div>
                        @if($s['discount'] > 0)<div><span>Concession</span><strong>{{ $inr($s['discount']) }}</strong></div>@endif
                        <div><span>Paid</span><strong class="text-success">{{ $inr($s['paid']) }}</strong></div>
                        <div class="{{ $s['balance'] > 0 ? 'due' : 'ok' }}"><span>Balance</span><strong>{{ $inr($s['balance']) }}</strong></div>
                        @if($s['overdue'] > 0)<div class="due"><span>Overdue now</span><strong>{{ $inr($s['overdue']) }}</strong></div>@endif
                    </div>
                    <h2 class="mf-h2">Instalments</h2>
                    <div class="table-responsive"><table class="table table-sm align-middle">
                        <thead><tr><th>Fee</th><th>Due date</th><th class="text-end">Amount</th><th>Status</th></tr></thead>
                        <tbody>
                        @foreach($s['dues'] as $d)
                            <tr><td>{{ $d->label }}</td><td><small>{{ \Illuminate\Support\Carbon::parse($d->due_date)->format('d M Y') }}</small></td><td class="text-end">{{ $inr($d->amount) }}</td><td><span class="badge {{ $badge[$d->state] }}">{{ $label[$d->state] }}</span>@if($d->state === 'part') <small>{{ $inr($d->left) }} left</small>@endif</td></tr>
                        @endforeach
                        </tbody>
                    </table></div>
                    <h2 class="mf-h2">Payments</h2>
                    @php($valid = $s['receipts']->whereNull('cancelled_at')->sortByDesc('id'))
                    @if($valid->isEmpty())
                        <p class="small text-muted">No payment recorded yet.</p>
                    @else
                    <div class="list-group mb-2">
                        @foreach($valid as $r)
                            <a class="list-group-item list-group-item-action d-flex justify-content-between align-items-center" href="{{ route('my-fees-receipt', $r->id) }}" target="_blank" rel="noopener">
                                <span><strong>{{ $inr($r->amount) }}</strong> · {{ \Illuminate\Support\Carbon::parse($r->paid_on)->format('d M Y') }} · {{ $modes[$r->mode] ?? $r->mode }}<br><small class="text-muted">{{ $r->receipt_no }}</small></span>
                                <span class="small"><i class="bi bi-printer me-1"></i>Receipt</span>
                            </a>
                        @endforeach
                    </div>
                    @endif
                    @if($s['balance'] >= 1)
                        @php
                            // Suggest what is overdue, else the next instalment, never more than the balance.
                            $next = $s['dues']->first(fn ($d) => $d->left > 0);
                            $suggest = round(min($s['balance'], $s['overdue'] > 0 ? $s['overdue'] : ($next->left ?? $s['balance'])), 2);
                        @endphp
                        <x-razorpay-pay purpose="fee" :max="$s['balance']" :suggest="$suggest" />
                    @endif
                    <p class="small text-muted mb-0"><i class="bi bi-info-circle me-1"></i>You can also pay at your centre or the head office (cash, UPI, bank or cheque) and ask for a receipt.</p>
                @endif
            </div></div>
        </section>
    </main>
    @section('extracss')
    <style>
        #my-fees { background: {{ brand('primary', '#7a0202') }}21; }
        #my-fees .mf-wrap { padding: 2.5rem clamp(12px, 4vw, 72px); }
        #my-fees .mf-head { text-align: center; margin-bottom: 18px; }
        #my-fees .mf-head-img { display: block; margin: 0 auto; width: 100%; max-width: 560px; height: auto; }
        #my-fees .mf-head-title { display: inline-block; margin-top: 8px; background: {{ brand('orange', '#F39A2B') }}; color: {{ brand('primary', '#7a0202') }}; font-weight: 800; font-size: 18px; padding: 6px 18px; }
        #my-fees .mf-box { border: 1px solid #f0dfc0; border-radius: 14px; padding: 18px; background: #fffdf6; }
        #my-fees .mf-box h2, #my-fees .mf-h2 { font-size: 17px; font-weight: 800; color: {{ brand('primary', '#7a0202') }}; margin: 16px 0 8px; }
        #my-fees .mf-kpis { display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 10px; }
        #my-fees .mf-kpis > div { background: #fffdf6; border: 1px solid #f0dfc0; border-radius: 12px; padding: 12px 14px; }
        #my-fees .mf-kpis span { display: block; font-size: 12px; color: #6b5b5b; font-weight: 600; text-transform: uppercase; }
        #my-fees .mf-kpis strong { font-size: 20px; font-variant-numeric: tabular-nums; }
        #my-fees .mf-kpis .due strong { color: #b00020; } #my-fees .mf-kpis .ok strong { color: #1B6F1B; }
        @media (max-width: 767.98px) { #my-fees .mf-wrap { padding: 1rem; } }
    </style>
    @endsection
</x-DefaultLayout>
