<?php

namespace App\Services;

use App\Support\Notify;
use App\Support\PortalAccess;
use App\Support\Razorpay;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use Throwable;

/**
 * Online payments (Razorpay): open an order, then — after Checkout returns, or
 * Razorpay's webhook arrives, whichever is first — check it with Razorpay and
 * give what was paid for exactly once:
 *  - wallet_topup: the amount is added to the study centre's wallet;
 *  - portal_activation: the student's portal opens for the next year.
 */
class OnlinePayments
{
    public const MIN_TOPUP = 100;
    public const MAX_TOPUP = 200000;
    public const EXAM_MODE = 'Paid Online (Razorpay)';
    public const PURPOSES = ['wallet_topup' => 'Wallet top-up', 'portal_activation' => 'Portal activation', 'exam_form' => 'Exam form fee', 'admission' => 'Admission fee', 'student_fee' => 'Student fee'];

    /** Opens a Razorpay order and records it. Returns the row. */
    public function start(string $purpose, string $payerType, string $payerRef, ?string $payerName, float $rupees, array $meta = []): object
    {
        $paise = (int) round($rupees * 100);
        if ($paise < 100) {
            throw new RuntimeException('The amount is too small.');
        }
        $order = Razorpay::createOrder($paise, $purpose . ':' . substr(md5($payerRef . microtime()), 0, 12), [
            'purpose' => $purpose, 'payer' => mb_substr($payerType . ' ' . $payerRef, 0, 250), 'site' => parse_url((string) config('app.url'), PHP_URL_HOST),
        ]);
        $id = DB::table('online_payments')->insertGetId([
            'purpose' => $purpose, 'payer_type' => $payerType, 'payer_ref' => $payerRef, 'payer_name' => $payerName ? mb_substr($payerName, 0, 250) : null,
            'amount_paise' => $paise, 'currency' => 'INR', 'rzp_order_id' => $order['id'], 'status' => 'created',
            'meta' => json_encode($meta), 'created_at' => now(), 'updated_at' => now(),
        ]);

        return DB::table('online_payments')->where('id', $id)->first();
    }

    /**
     * Confirms a payment for an order and fulfils it once. Safe to call many
     * times (Checkout callback and webhook). Returns the updated row.
     */
    public function confirm(string $orderId, string $paymentId): object
    {
        $row = DB::table('online_payments')->where('rzp_order_id', $orderId)->first();
        if (!$row) {
            throw new RuntimeException('Unknown order.');
        }
        if ($row->status === 'paid') {
            return $row;
        }

        $p = Razorpay::payment($paymentId);
        if (($p['order_id'] ?? null) !== $orderId || (int) ($p['amount'] ?? 0) !== (int) $row->amount_paise || ($p['currency'] ?? '') !== 'INR') {
            $this->fail($row->id, 'Payment does not match the order.');
            throw new RuntimeException('Payment does not match the order.');
        }
        if (($p['status'] ?? '') === 'authorized') {
            $p = Razorpay::capture($paymentId, (int) $row->amount_paise);
        }
        if (($p['status'] ?? '') !== 'captured') {
            if (($p['status'] ?? '') === 'failed') {
                $this->fail($row->id, (string) ($p['error_description'] ?? 'Payment failed.'));
            }
            throw new RuntimeException('Payment is not complete yet (' . ($p['status'] ?? 'unknown') . ').');
        }

        return DB::transaction(function () use ($row, $paymentId, $p) {
            $r = DB::table('online_payments')->where('id', $row->id)->lockForUpdate()->first();
            if ($r->status === 'paid') {
                return $r;
            }
            $ref = $this->fulfil($r, $paymentId);
            DB::table('online_payments')->where('id', $r->id)->update([
                'status' => 'paid', 'rzp_payment_id' => $paymentId, 'method' => mb_substr((string) ($p['method'] ?? ''), 0, 20) ?: null,
                'fulfil_ref' => $ref, 'error' => null, 'paid_at' => now(), 'updated_at' => now(),
            ]);
            $this->notify($r);

            return DB::table('online_payments')->where('id', $r->id)->first();
        });
    }

    public function fail(int $id, string $why): void
    {
        DB::table('online_payments')->where('id', $id)->where('status', '!=', 'paid')
            ->update(['status' => 'failed', 'error' => mb_substr($why, 0, 250), 'updated_at' => now()]);
    }

    private function fulfil(object $r, string $paymentId): string
    {
        $rupees = $r->amount_paise / 100;
        if ($r->purpose === 'wallet_topup') {
            $t = app(WalletService::class)->credit((int) $r->payer_ref, $rupees, 'online_payment', 'Online payment (Razorpay ' . $paymentId . ')', 'system', null, 'rzp:' . $paymentId);

            return 'wallet_txn:' . $t->id;
        }
        if ($r->purpose === 'portal_activation') {
            [$source, $enrollment] = explode('|', $r->payer_ref, 2);
            [$from, $until] = PortalAccess::nextPeriod($source, $enrollment);
            $id = DB::table('portal_activations')->insertGetId([
                'student_source' => $source, 'enrollment_no' => $enrollment, 'student_name' => $r->payer_name, 'amount' => $rupees,
                'payment_mode' => 'online', 'payment_reference' => $paymentId, 'payment_date' => now('Asia/Kolkata')->toDateString(),
                'status' => 'approved', 'admin_note' => 'Paid online (Razorpay)', 'valid_from' => $from->toDateString(), 'valid_until' => $until->toDateString(),
                'requested_at' => now('UTC'), 'actioned_at' => now('UTC'), 'actioned_by_type' => 'online', 'actioned_by' => null, 'created_at' => now(), 'updated_at' => now(),
            ]);
            PortalAccess::forget($source, $enrollment);
            DB::afterCommit(function () use ($id) {
                \App\Support\PortalNotifier::decided($id);
            });

            return 'activation:' . $id;
        }
        if ($r->purpose === 'exam_form') {
            $app = \App\Models\ExamFormApplication::lockForUpdate()->find((int) $r->payer_ref);
            if (!$app) {
                throw new RuntimeException('Exam form not found.');
            }
            $payload = (array) $app->payload;
            $payload['txn_id'] = $paymentId;
            $payload['pay_mode'] = self::EXAM_MODE;
            $app->forceFill(['pay_state' => 'paid_online', 'pay_mode' => self::EXAM_MODE, 'payload' => $payload])->save();

            return 'exam_form:' . $app->id;
        }
        if ($r->purpose === 'admission') {
            $app = \App\Models\OnlineApplication::lockForUpdate()->find((int) $r->payer_ref);
            if (!$app) {
                throw new RuntimeException('Application not found.');
            }
            $app->forceFill([
                'payment_status' => 'submitted', 'payment_mode' => 'online', 'payment_transaction_id' => $paymentId,
                'payment_date' => now('Asia/Kolkata')->toDateString(), 'payment_bank' => 'Razorpay (online, verified)', 'payment_amount' => $rupees,
            ])->save();
            DB::afterCommit(function () use ($app, $paymentId) {
                try {
                    \App\Support\FormNotifier::submitted('online admission application', [
                        'Application no.' => $app->online_applicant_applicstion_no, 'Name' => $app->online_applicant_name,
                        'Course' => $app->online_applicant_chcourse, 'Department' => $app->online_applicant_cd, 'Session' => $app->online_applicant_csession,
                        'Mobile' => $app->online_applicant_mobile_no, 'Email' => $app->online_applicant_email_id, 'Payment' => 'Paid online (Razorpay ' . $paymentId . ')',
                    ], $app->online_applicant_email_id, $app->online_applicant_name, $app->online_applicant_applicstion_no);
                } catch (Throwable $e) {
                    report($e);
                }
            });

            return 'admission:' . $app->id;
        }
        if ($r->purpose === 'student_fee') {
            // payer_ref is "source|enrollment"; the fee account must still belong to that student.
            [$source, $enrollment] = array_pad(explode('|', (string) $r->payer_ref, 2), 2, '');
            $accountId = (int) (json_decode((string) $r->meta, true)['account_id'] ?? 0);
            $account = DB::table('erp_fee_accounts')->where('id', $accountId)->where('student_source', $source)->where('enrollment_no', $enrollment)->lockForUpdate()->first();
            if (!$account) {
                throw new RuntimeException('Fee account not found.');
            }
            // The money is taken, so it is always recorded in full, even if the office
            // recorded another payment meanwhile (the balance then shows an advance).
            $today = \Illuminate\Support\Carbon::today('Asia/Kolkata');
            $rid = DB::table('erp_receipts')->insertGetId([
                'receipt_no' => app(FeeService::class)->nextReceiptNo($today), 'erp_fee_account_id' => $account->id, 'amount' => $rupees,
                'paid_on' => $today->toDateString(), 'mode' => 'online', 'reference' => 'Razorpay ' . $paymentId, 'note' => 'Paid online by the student',
                'received_by_type' => 'online', 'received_by' => 0, 'created_at' => now(), 'updated_at' => now(),
            ]);
            DB::table('erp_fee_accounts')->where('id', $account->id)->update(['updated_at' => now()]);

            return 'fee_receipt:' . $rid;
        }
        throw new RuntimeException('Unknown payment purpose.');
    }

    private function notify(object $r): void
    {
        $rupees = FeeService::inr($r->amount_paise / 100);
        DB::afterCommit(function () use ($r, $rupees) {
            try {
                $what = self::PURPOSES[$r->purpose] ?? $r->purpose;
                Notify::admin('Online payment received', "$what $rupees from " . ($r->payer_name ?: $r->payer_ref), route('admin-online-payments'), 'credit-card');
            } catch (Throwable $e) {
                report($e);
            }
        });
    }
}
