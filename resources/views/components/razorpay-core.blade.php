{{-- Shared Razorpay Checkout code (once per page): GahscPay.start(orderUrl, body, report).
     report(state, text, result) with state = 'busy' | 'ok' | 'wait' | 'error' | 'cancel'. --}}
@once
<script>
window.GahscPay = window.GahscPay || (function () {
    var verifyUrl = @json(route('rzp-verify')), failUrl = @json(route('rzp-failed'));
    function csrf() { var m = document.querySelector('meta[name="csrf-token"],meta[name="Csrf-token"]'); return m ? m.getAttribute('content') : @json(csrf_token()); }
    function post(url, body) {
        return fetch(url, { method: 'POST', credentials: 'same-origin', headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf(), 'X-Requested-With': 'XMLHttpRequest' }, body: JSON.stringify(body || {}) })
            .then(function (r) { return r.json().catch(function () { return {}; }).then(function (j) { j._status = r.status; return j; }); });
    }
    function load() {
        return new Promise(function (ok, bad) {
            if (window.Razorpay) return ok();
            var s = document.createElement('script'); s.src = 'https://checkout.razorpay.com/v1/checkout.js'; s.onload = ok; s.onerror = function () { bad(new Error('load')); };
            document.head.appendChild(s);
        });
    }
    function start(orderUrl, body, report) {
        report('busy', 'Opening secure payment…');
        return Promise.all([post(orderUrl, body), load()]).then(function (res) {
            var o = res[0];
            if (!o.checkout) { report('error', o.message || (o.errors ? Object.values(o.errors)[0][0] : 'Could not start the payment.')); return; }
            var opts = o.checkout, orderId = opts.order_id;
            opts.handler = function (r) {
                report('busy', 'Confirming the payment…');
                post(verifyUrl, r).then(function (v) { report(v.ok === true ? 'ok' : (v._status === 202 ? 'wait' : 'error'), v.message || 'Done.', { done: o.done, payment_id: v.payment_id || r.razorpay_payment_id }); });
            };
            opts.modal = { ondismiss: function () { report('cancel', 'Payment cancelled. No money was taken.'); }, confirm_close: true };
            var rz = new Razorpay(opts);
            rz.on('payment.failed', function (r) {
                var why = (r && r.error && r.error.description) || 'Payment failed.';
                report('error', why + ' You can try again.');
                post(failUrl, { order_id: orderId, reason: why });
            });
            rz.open();
        }).catch(function () { report('error', 'Could not reach the payment page. Check the internet connection and try again.'); });
    }
    return { start: start };
})();
</script>
@endonce
