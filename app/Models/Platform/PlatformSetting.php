<?php

namespace App\Models\Platform;

use Illuminate\Database\Eloquent\Model;

/** Platform-wide settings (the owner's payment details shown to institutes). */
class PlatformSetting extends Model
{
    protected $connection = 'landlord';
    protected $primaryKey = 'key';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $guarded = [];

    public const PAYMENT_KEYS = [
        'pay_payee' => 'Payee name', 'pay_bank' => 'Bank name', 'pay_account' => 'Account number', 'pay_ifsc' => 'IFSC',
        'pay_upi' => 'UPI ID', 'pay_note' => 'Note for institutes',
    ];

    public static function get(string $key, ?string $default = null): ?string
    {
        return static::find($key)?->value ?? $default;
    }

    public static function put(string $key, ?string $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
    }

    /** All payment details as key => value. */
    public static function payment(): array
    {
        $rows = static::whereIn('key', array_merge(array_keys(self::PAYMENT_KEYS), ['pay_qr']))->pluck('value', 'key');

        return collect(array_keys(self::PAYMENT_KEYS))->push('pay_qr')->mapWithKeys(fn ($k) => [$k => $rows[$k] ?? null])->all();
    }
}
