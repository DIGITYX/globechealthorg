{{-- "Pay online" with Razorpay Checkout.
     purpose: wallet (amount box), portal (fixed fee), admission (fixed amount) or fee (student fees:
     amount box up to `max` = the balance, filled with `suggest`). Renders nothing until the admin saves Razorpay keys. --}}
@props(['purpose' => 'wallet', 'fee' => null, 'max' => null, 'suggest' => null])
@if(\App\Support\Razorpay::enabled())
@php
    $uid = 'rzp-' . $purpose;
    $orderUrl = ['wallet' => route('rzp-wallet-order'), 'portal' => route('rzp-portal-order'), 'admission' => route('rzp-admission-order'), 'fee' => route('rzp-fee-order')][$purpose];
    $note = [
        'wallet' => 'The money is added to your wallet as soon as the payment succeeds — no screenshot, no waiting.',
        'portal' => 'Your portal opens as soon as the payment succeeds — no screenshot, no waiting.',
        'admission' => 'No screenshot or transaction ID needed: the payment is confirmed automatically and your application goes to the office.',
        'fee' => 'Pay the full balance or a part of it. Your receipt is made as soon as the payment succeeds.',
    ][$purpose];
@endphp
<x-razorpay-core />
<div class="rzp-box" id="{{ $uid }}">
    <div class="d-flex align-items-center gap-2 mb-2">
        <i class="bi bi-lightning-charge-fill" style="color:{{ brand('primary', '#7A0202') }}"></i>
        <strong class="main-font">Pay online — instant</strong>
        @if(\App\Support\Razorpay::testMode())<span class="badge bg-warning text-dark">TEST MODE</span>@endif
    </div>
    <p class="small text-muted mb-2">UPI, debit / credit card, net banking or wallet, through Razorpay. {{ $note }}</p>
    <form class="d-flex flex-wrap gap-2 align-items-center rzp-form" novalidate>
        @if($purpose === 'wallet')
        <div class="input-group" style="max-width:240px">
            <span class="input-group-text">₹</span>
            <input type="number" name="amount" class="form-control" min="{{ \App\Services\OnlinePayments::MIN_TOPUP }}" max="{{ \App\Services\OnlinePayments::MAX_TOPUP }}" step="1" placeholder="Amount" required inputmode="numeric">
        </div>
        @endif
        @if($purpose === 'fee')
        <label class="visually-hidden" for="{{ $uid }}-amount">Amount to pay</label>
        <div class="input-group" style="max-width:240px">
            <span class="input-group-text">₹</span>
            <input type="number" id="{{ $uid }}-amount" name="amount" class="form-control" min="1" max="{{ $max }}" step="any" value="{{ $suggest }}" placeholder="Amount" required inputmode="decimal">
        </div>
        @endif
        <button type="submit" class="btn rzp-btn"><i class="bi bi-shield-lock me-1"></i>Pay {{ $fee ? \App\Services\FeeService::inr($fee) : '' }} online</button>
    </form>
    <div class="rzp-msg small mt-2" role="status" aria-live="polite"></div>
</div>
<style>
    .rzp-box { background:#fff; border:2px solid {{ brand('primary', '#7A0202') }}22; border-radius:14px; padding:14px 16px; margin-bottom:1rem; }
    .rzp-btn { background:{{ brand('primary', '#7A0202') }}; color:{{ brand('accent', '#FBD13A') }}; font-weight:700; }
    .rzp-btn:disabled { opacity:.6; }
</style>
<script>
(function () {
    var box = document.getElementById(@json($uid)), form = box.querySelector('.rzp-form'), msg = box.querySelector('.rzp-msg'), btn = form.querySelector('button');
    var CLS = { ok: 'text-success fw-semibold', error: 'text-danger', wait: 'text-muted', busy: 'text-muted', cancel: 'text-muted' };
    form.addEventListener('submit', function (e) {
        e.preventDefault();
        var body = {}, amt = form.querySelector('[name=amount]');
        if (amt) {
            var v = Number(amt.value);
            if (!v || v < Number(amt.min) || v > Number(amt.max)) { msg.className = 'rzp-msg small mt-2 text-danger'; msg.textContent = 'Enter an amount between ₹' + amt.min + ' and ₹' + Number(amt.max).toLocaleString('en-IN') + '.'; amt.focus(); return; }
            body.amount = v;
        }
        btn.disabled = true;
        GahscPay.start(@json($orderUrl), body, function (state, text, res) {
            msg.className = 'rzp-msg small mt-2 ' + (CLS[state] || '');
            msg.textContent = text;
            if (state === 'ok') { setTimeout(function () { if (res && res.done) window.location.href = res.done; else window.location.reload(); }, 1800); }
            else if (state !== 'busy' && state !== 'wait') btn.disabled = false;
        });
    });
})();
</script>
@endif
