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

    /* ------------------------------ Certificate ------------------------------ */

    /**
     * A certificate exists only once the application has been approved and a
     * membership number minted. Award and honorary types get one on approval too;
     * engagement and interest forms never do - there is nothing to certify.
     */
    public static function certified(MembershipSubmission $m): bool
    {
        return $m->status === 'approved' && in_array($m->type, [
            MembershipSubmission::TYPE_MEMBERSHIP,
            MembershipSubmission::TYPE_NOMINATION,
            MembershipSubmission::TYPE_HONORARY,
        ], true);
    }

    /** Public page that confirms a certificate is genuine. */
    public static function verifyUrl(MembershipSubmission $m): string
    {
        return route('membership-verify', ['no' => $m->membership_no ?: $m->reference]);
    }

    /** What the certificate prints. Signatures and stamp come from the shared office
     *  record ("Add sign"), the same source fellowship certificates fall back to. */
    public static function certificateData(MembershipSubmission $m): array
    {
        $sign = DB::table('add_sign')->first();
        $signatories = [];
        foreach ([['Controller of Examinations', $sign->examination_controller ?? null],
                  ['Director (Academics)', $sign->director_academics ?? null]] as [$title, $img]) {
            $signatories[] = ['title' => $title, 'image' => $img ? url('storage/' . ltrim($img, '/')) : null];
        }

        return [
            'm' => $m,
            'signatories' => $signatories,
            'stamp' => ($sign->stamp_pic ?? null) ? url('storage/' . ltrim($sign->stamp_pic, '/')) : null,
            'qr' => \App\Support\LocalCode::qr(self::verifyUrl($m)),
            'verifyUrl' => self::verifyUrl($m),
            'org' => org_name('Globe Allied Healthcare Skill Council'),
            'short' => strtoupper(org_short('GAHSC')),
            'address' => org_contact('address', ''),
            'email' => org_contact('email', ''),
            'website' => org_contact('website', ''),
            'issuedOn' => $m->approved_at?->timezone('Asia/Kolkata'),
        ];
    }
}
