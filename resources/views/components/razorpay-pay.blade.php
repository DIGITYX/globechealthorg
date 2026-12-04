{{-- "Pay online" with Razorpay Checkout.
     purpose: wallet (shows an amount box) or portal (fixed fee). Renders nothing until the admin saves Razorpay keys. --}}
@props(['purpose' => 'wallet', 'fee' => null])
@if(\App\Support\Razorpay::enabled())
@php $uid = 'rzp-' . $purpose; @endphp
<div class="rzp-box" id="{{ $uid }}">
    <div class="d-flex align-items-center gap-2 mb-2">
        <i class="bi bi-lightning-charge-fill" style="color:{{ brand('primary', '#7A0202') }}"></i>
        <strong class="main-font">Pay online — instant</strong>
        @if(\App\Support\Razorpay::testMode())<span class="badge bg-warning text-dark">TEST MODE</span>@endif
    </div>
    <p class="small text-muted mb-2">UPI, debit / credit card, net banking or wallet, through Razorpay. {{ $purpose === 'wallet' ? 'The money is added to your wallet as soon as the payment succeeds — no screenshot, no waiting.' : 'Your portal opens as soon as the payment succeeds — no screenshot, no waiting.' }}</p>
    <form class="d-flex flex-wrap gap-2 align-items-center rzp-form" novalidate>
        @if($purpose === 'wallet')
        <div class="input-group" style="max-width:240px">
            <span class="input-group-text">₹</span>
            <input type="number" name="amount" class="form-control" min="{{ \App\Services\OnlinePayments::MIN_TOPUP }}" max="{{ \App\Services\OnlinePayments::MAX_TOPUP }}" step="1" placeholder="Amount" required inputmode="numeric">
        </div>
        @endif
        <button type="submit" class="btn rzp-btn"><i class="bi bi-shield-lock me-1"></i>Pay {{ $purpose === 'portal' && $fee ? \App\Services\FeeService::inr($fee) : '' }} online</button>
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
    var orderUrl = @json($purpose === 'wallet' ? route('rzp-wallet-order') : route('rzp-portal-order'));
    var verifyUrl = @json(route('rzp-verify')), failUrl = @json(route('rzp-failed'));
    var csrf = @json(csrf_token());
    function say(text, ok) { msg.className = 'rzp-msg small mt-2 ' + (ok === true ? 'text-success fw-semibold' : ok === false ? 'text-danger' : 'text-muted'); msg.textContent = text; }
    function post(url, body) {
        return fetch(url, { method: 'POST', credentials: 'same-origin', headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf, 'X-Requested-With': 'XMLHttpRequest' }, body: JSON.stringify(body || {}) })
            .then(function (r) { return r.json().catch(function () { return {}; }).then(function (j) { j._status = r.status; return j; }); });
    }
    function loadCheckout() {
        return new Promise(function (ok, bad) {
            if (window.Razorpay) return ok();
            var s = document.createElement('script'); s.src = 'https://checkout.razorpay.com/v1/checkout.js'; s.onload = ok; s.onerror = function () { bad(new Error('load')); };
            document.head.appendChild(s);
        });
    }
    form.addEventListener('submit', function (e) {
        e.preventDefault();
        var body = {};
        var amt = form.querySelector('[name=amount]');
        if (amt) {
            var v = Number(amt.value);
            if (!v || v < Number(amt.min) || v > Number(amt.max)) { say('Enter an amount between ₹' + amt.min + ' and ₹' + Number(amt.max).toLocaleString('en-IN') + '.', false); amt.focus(); return; }
            body.amount = v;
        }
        btn.disabled = true; say('Opening secure payment…');
        Promise.all([post(orderUrl, body), loadCheckout()]).then(function (res) {
            var o = res[0];
            if (!o.checkout) { btn.disabled = false; say(o.message || (o.errors ? Object.values(o.errors)[0][0] : 'Could not start the payment.'), false); return; }
            var opts = o.checkout, orderId = opts.order_id;
            opts.handler = function (r) {
                say('Confirming the payment…');
                post(verifyUrl, r).then(function (v) {
                    say(v.message || 'Done.', v.ok === true ? true : (v._status === 202 ? null : false));
                    if (v.ok) setTimeout(function () { window.location.href = o.done; }, 1800); else btn.disabled = false;
                });
            };
            opts.modal = { ondismiss: function () { btn.disabled = false; say('Payment cancelled. No money was taken.'); }, confirm_close: true };
            var rz = new Razorpay(opts);
            rz.on('payment.failed', function (r) {
                var why = (r && r.error && r.error.description) || 'Payment failed.';
                say(why + ' You can try again.', false); btn.disabled = false;
                post(failUrl, { order_id: orderId, reason: why });
            });
            rz.open();
        }).catch(function () { btn.disabled = false; say('Could not reach the payment page. Check the internet connection and try again.', false); });
    });
})();
</script>
@endif
