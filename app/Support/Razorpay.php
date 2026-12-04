<?php

namespace App\Support;

use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * Small Razorpay client (Orders and Payments API). Keys are entered on the admin
 * Integrations page (AppSecrets); the secret never reaches the browser.
 */
class Razorpay
{
    private const API = 'https://api.razorpay.com/v1/';

    public static function keyId(): string
    {
        return (string) AppSecrets::get('razorpay_key_id', (string) env('RAZORPAY_KEY_ID', ''));
    }

    private static function secret(): string
    {
        return (string) AppSecrets::get('razorpay_key_secret', (string) env('RAZORPAY_KEY_SECRET', ''));
    }

    public static function webhookSecret(): string
    {
        return (string) AppSecrets::get('razorpay_webhook_secret', (string) env('RAZORPAY_WEBHOOK_SECRET', ''));
    }

    public static function enabled(): bool
    {
        return self::keyId() !== '' && self::secret() !== '';
    }

    public static function testMode(): bool
    {
        return str_starts_with(self::keyId(), 'rzp_test_');
    }

    public static function createOrder(int $amountPaise, string $receipt, array $notes = []): array
    {
        return self::call('post', 'orders', ['amount' => $amountPaise, 'currency' => 'INR', 'receipt' => mb_substr($receipt, 0, 40), 'notes' => $notes]);
    }

    public static function payment(string $paymentId): array
    {
        return self::call('get', 'payments/' . rawurlencode($paymentId));
    }

    public static function capture(string $paymentId, int $amountPaise): array
    {
        return self::call('post', 'payments/' . rawurlencode($paymentId) . '/capture', ['amount' => $amountPaise, 'currency' => 'INR']);
    }

    /** Checks the keys: lists one order. */
    public static function ping(): void
    {
        self::call('get', 'orders', ['count' => 1]);
    }

    /** Checkout's signature: HMAC-SHA256 of "order_id|payment_id" with the key secret. */
    public static function validSignature(string $orderId, string $paymentId, string $signature): bool
    {
        return self::secret() !== '' && hash_equals(hash_hmac('sha256', $orderId . '|' . $paymentId, self::secret()), $signature);
    }

    public static function validWebhook(string $body, string $signature): bool
    {
        $s = self::webhookSecret();

        return $s !== '' && $signature !== '' && hash_equals(hash_hmac('sha256', $body, $s), $signature);
    }

    private static function call(string $method, string $path, array $data = []): array
    {
        if (!self::enabled()) {
            throw new RuntimeException('Razorpay keys are not set.');
        }
        $req = Http::timeout(15)->withBasicAuth(self::keyId(), self::secret())->acceptJson();
        $res = $method === 'get' ? $req->get(self::API . $path, $data) : $req->asJson()->post(self::API . $path, $data);
        if (!$res->successful()) {
            $msg = (string) ($res->json('error.description') ?? ('HTTP ' . $res->status()));
            throw new RuntimeException('Razorpay: ' . $msg, $res->status());
        }

        return (array) $res->json();
    }
}
