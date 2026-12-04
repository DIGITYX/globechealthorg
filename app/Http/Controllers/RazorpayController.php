<?php

namespace App\Http\Controllers;

use App\Services\ExamModeService;
use App\Services\OnlinePayments;
use App\Support\PortalAccess;
use App\Support\Razorpay;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Throwable;

/**
 * Razorpay Checkout for centre wallet top-ups and student portal activation,
 * the return from Checkout, Razorpay's webhook, and the admin payments list.
 */
class RazorpayController extends Controller
{
    public function __construct(private OnlinePayments $payments)
    {
    }

    /** Study centre: open an order to add money to the wallet. */
    public function walletOrder(Request $request)
    {
        $c = Auth::guard('center')->user();
        abort_unless($c && Razorpay::enabled(), 403);
        $data = $request->validate(['amount' => 'required|numeric|min:' . OnlinePayments::MIN_TOPUP . '|max:' . OnlinePayments::MAX_TOPUP],
            ['amount.min' => 'The smallest online top-up is ₹' . OnlinePayments::MIN_TOPUP . '.', 'amount.max' => 'The largest online top-up is ₹' . number_format(OnlinePayments::MAX_TOPUP) . '.']);
        $amount = round((float) $data['amount'], 2);

        return $this->order('wallet_topup', 'center', (string) $c->id, (string) $c->institute_name, $amount, [
            'description' => 'Wallet top-up', 'email' => $c->institute_email ?? null, 'contact' => $c->institute_phone ?? null,
            'done' => route('center-dashboard'),
        ]);
    }

    /** Student: open an order for the yearly portal activation fee. */
    public function portalOrder()
    {
        $me = session('student_login') && session('student_enrollment') && session('student_type')
            ? ['source' => (string) session('student_type'), 'enrollment' => (string) session('student_enrollment'), 'name' => (string) session('student_name')] : null;
        abort_unless($me && Razorpay::enabled(), 403);
        if (PortalAccess::status($me['source'], $me['enrollment'])['pending'] ?? false) {
            return response()->json(['message' => 'Your earlier payment proof is still being checked by the office.'], 422);
        }
        $contact = app(ExamModeService::class)->contact($me['source'], $me['enrollment']) ?? [];

        return $this->order('portal_activation', 'student', $me['source'] . '|' . $me['enrollment'], trim((string) ($me['name'] ?: ($contact['name'] ?? ''))), (float) config('portal.activation_fee'), [
            'description' => 'Student portal — 1 year', 'email' => $contact['email'] ?? null, 'contact' => null, 'done' => route('portal-activation'),
        ]);
    }

    /** Checkout finished in the browser: check the signature and the payment, then fulfil. */
    public function verify(Request $request)
    {
        $data = $request->validate([
            'razorpay_order_id' => 'required|string|max:40', 'razorpay_payment_id' => 'required|string|max:40', 'razorpay_signature' => 'required|string|max:128',
        ]);
        $row = DB::table('online_payments')->where('rzp_order_id', $data['razorpay_order_id'])->first();
        abort_unless($row && $this->owns($row), 404);
        if (!Razorpay::validSignature($data['razorpay_order_id'], $data['razorpay_payment_id'], $data['razorpay_signature'])) {
            return response()->json(['ok' => false, 'message' => 'The payment could not be verified. If money was taken, it will be checked automatically; please contact the office with the payment ID.'], 422);
        }
        try {
            $row = $this->payments->confirm($data['razorpay_order_id'], $data['razorpay_payment_id']);
        } catch (Throwable $e) {
            report($e);

            return response()->json(['ok' => false, 'message' => 'Payment received by Razorpay but not confirmed yet. It is checked again automatically within a few minutes. Payment ID: ' . $data['razorpay_payment_id']], 202);
        }

        return response()->json(['ok' => true, 'message' => $row->purpose === 'wallet_topup'
            ? 'Payment successful. ' . \App\Services\FeeService::inr($row->amount_paise / 100) . ' has been added to your wallet.'
            : 'Payment successful. Your student portal is now open.']);
    }

    /** Checkout closed or failed in the browser. */
    public function failed(Request $request)
    {
        $data = $request->validate(['order_id' => 'required|string|max:40', 'reason' => 'nullable|string|max:250']);
        $row = DB::table('online_payments')->where('rzp_order_id', $data['order_id'])->first();
        if ($row && $this->owns($row) && $row->status === 'created' && !empty($data['reason'])) {
            $this->payments->fail($row->id, $data['reason']);
        }

        return response()->json(['ok' => true]);
    }

    /** Razorpay server-to-server events (payment.captured, order.paid). No login, signed with the webhook secret. */
    public function webhook(Request $request)
    {
        $body = $request->getContent();
        if (!Razorpay::validWebhook($body, (string) $request->header('X-Razorpay-Signature'))) {
            return response()->json(['ok' => false], 400);
        }
        $event = (string) $request->json('event');
        $payment = (array) $request->json('payload.payment.entity', []);
        $orderId = (string) ($payment['order_id'] ?? $request->json('payload.order.entity.id', ''));
        if ($orderId === '' || !DB::table('online_payments')->where('rzp_order_id', $orderId)->exists()) {
            return response()->json(['ok' => true, 'ignored' => true]);
        }
        try {
            if (in_array($event, ['payment.captured', 'order.paid', 'payment.authorized'], true) && !empty($payment['id'])) {
                $this->payments->confirm($orderId, (string) $payment['id']);
            } elseif ($event === 'payment.failed') {
                $id = DB::table('online_payments')->where('rzp_order_id', $orderId)->value('id');
                $this->payments->fail((int) $id, (string) ($payment['error_description'] ?? 'Payment failed.'));
            }
        } catch (Throwable $e) {
            report($e);

            return response()->json(['ok' => false], 500);   // Razorpay retries later
        }

        return response()->json(['ok' => true]);
    }

    /** Admin: all online payments. */
    public function index(Request $request)
    {
        $status = in_array($request->query('status'), ['paid', 'created', 'failed'], true) ? $request->query('status') : null;
        $rows = DB::table('online_payments')->when($status, fn ($q) => $q->where('status', $status))->orderByDesc('id')->paginate(50)->withQueryString();

        return view('panel.online-payments', [
            'rows' => $rows, 'status' => $status, 'enabled' => Razorpay::enabled(), 'test' => Razorpay::testMode(),
            'totals' => DB::table('online_payments')->where('status', 'paid')->selectRaw('purpose, COUNT(*) n, SUM(amount_paise) p')->groupBy('purpose')->get()->keyBy('purpose'),
        ]);
    }

    private function order(string $purpose, string $payerType, string $payerRef, string $name, float $amount, array $o)
    {
        try {
            $row = $this->payments->start($purpose, $payerType, $payerRef, $name, $amount);
        } catch (Throwable $e) {
            report($e);

            return response()->json(['message' => 'Online payment is not available right now. Please try again later.'], 503);
        }

        return response()->json(['checkout' => [
            'key' => Razorpay::keyId(), 'amount' => (int) $row->amount_paise, 'currency' => 'INR', 'order_id' => $row->rzp_order_id,
            'name' => brand_tenant()?->name ?: config('organization.name.en'), 'description' => $o['description'],
            'image' => brand_asset('assets/images/logo-web.png'),
            'prefill' => array_filter(['name' => $name, 'email' => $o['email'] ?? null, 'contact' => $o['contact'] ?? null]),
            'theme' => ['color' => brand('primary', '#7A0202')],
            'notes' => ['purpose' => $purpose],
        ], 'done' => $o['done']]);
    }

    /** Only the payer may report on their own order. */
    private function owns(object $row): bool
    {
        if ($row->payer_type === 'center') {
            return (string) Auth::guard('center')->id() === $row->payer_ref;
        }

        return $row->payer_type === 'student' && session('student_login')
            && (string) session('student_type') . '|' . (string) session('student_enrollment') === $row->payer_ref;
    }
}
