<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Pledge settings — ONE global row (like DocumentFeeNew) holding the pledge
 * amount that the admin sets and the public pledge form displays as the
 * amount to pay.
 */
class PledgeSetting extends Model
{
    protected $table = 'pledge_settings';

    protected $fillable = [
        'pledge_amount',
    ];

    protected function casts(): array
    {
        return [
            'pledge_amount' => 'decimal:2',
        ];
    }

    /** The single global settings row (auto-created on first use). */
    public static function globalRow(): self
    {
        return static::query()->firstOrCreate(['id' => 1]);
    }

    /** Current pledge amount as a float. */
    public static function amount(): float
    {
        return (float) self::globalRow()->pledge_amount;
    }
}
