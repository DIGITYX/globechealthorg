<?php

namespace App\Support;

use App\Models\MembershipSubmission;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Membership fees and payment settings, held as key/value rows in
 * membership_settings - the same shape as fellowship_settings.
 *
 * No fee is invented here. Every category starts with no fee set, and a category
 * with no fee shows no payment step at all, so the public form keeps behaving as
 * it does today until the office fills the amounts in under
 * Membership -> membership settings.
 */
final class Membership
{
    /** Settings key holding the fee for one category, e.g. fee_individual_member. */
    public static function feeKey(string $category): string
    {
        return 'fee_' . Str::slug($category, '_');
    }

    /** All settings, with blanks for anything never saved. */
    public static function settings(): array
    {
        static $cache = null;
        if ($cache === null) {
            $cache = DB::table('membership_settings')->pluck('value', 'key')->all();
        }

        return $cache;
    }

    public static function put(string $key, ?string $value): void
    {
        DB::table('membership_settings')->updateOrInsert(
            ['key' => $key],
            ['value' => $value, 'updated_at' => now(), 'created_at' => now()]
        );
    }

    /** The fee for a category, or null when the office has not set one. */
    public static function fee(?string $category): ?float
    {
        if (!$category) {
            return null;
        }
        $raw = self::settings()[self::feeKey($category)] ?? null;

        return ($raw === null || trim((string) $raw) === '') ? null : (float) $raw;
    }

    /** True only when this category has a fee above zero to collect. */
    public static function paymentRequired(?string $category): bool
    {
        $fee = self::fee($category);

        return $fee !== null && $fee > 0;
    }

    /** Category => fee, for the admin screen and the public form's JS. */
    public static function feeTable(): array
    {
        $out = [];
        foreach (MembershipSubmission::CATEGORIES as $category) {
            $out[$category] = self::fee($category);
        }

        return $out;
    }

    /** Payment instructions shown with the QR, set by the office. */
    public static function paymentNote(): string
    {
        return (string) (self::settings()['payment_note'] ?? '');
    }
}
