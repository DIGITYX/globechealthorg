<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Enrollment verification fee settings — ONE global row (like PledgeSetting)
 * holding the fee the admin charges non-government applicants. Government
 * relationship requests are always free.
 */
class EnrollmentVerificationSetting extends Model
{
    protected $table = 'enrollment_verification_settings';

    protected $fillable = [
        'fee_amount',
    ];

    protected function casts(): array
    {
        return [
            'fee_amount' => 'decimal:2',
        ];
    }

    /** The single global settings row (auto-created on first use). */
    public static function globalRow(): self
    {
        return static::query()->firstOrCreate(['id' => 1]);
    }

    /** Current verification fee as a float. */
    public static function fee(): float
    {
        return (float) self::globalRow()->fee_amount;
    }
}
