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

    /* --------------------------- Fee per application --------------------------- */

    /**
     * Settings key holding the fee for one application form, e.g.
     * fee_type_award_nomination. Membership categories have their own keys
     * (feeKey); this covers the forms that have no category at all - award
     * nomination, honorary award, engagement, community engagement, consultant
     * and volunteer.
     */
    public static function typeFeeKey(string $type): string
    {
        return 'fee_type_' . Str::slug($type, '_');
    }

    /** The fee for one application form, or null when the office has not set one. */
    public static function typeFee(?string $type): ?float
    {
        if (!$type) {
            return null;
        }
        $raw = self::settings()[self::typeFeeKey($type)] ?? null;

        return ($raw === null || trim((string) $raw) === '') ? null : (float) $raw;
    }

    /**
     * The fee actually due for a submission. A membership application is
     * charged by category when that category has an amount; everything else
     * (and a category with no amount) falls back to the form's own fee.
     * Returns null when nothing is to be collected, so the form shows no
     * payment step at all.
     */
    public static function feeFor(?string $type, ?string $category = null): ?float
    {
        $fee = null;
        if ($type === MembershipSubmission::TYPE_MEMBERSHIP) {
            $fee = self::fee($category);
        }
        if ($fee === null) {
            $fee = self::typeFee($type);
        }

        return ($fee !== null && $fee > 0) ? $fee : null;
    }

    /**
     * Category => the fee actually due, for the public Become a Member form.
     * Unlike feeTable() this applies the fallback to the form's own fee, so the
     * form asks for payment exactly when the server will require it.
     */
    public static function effectiveFeeTable(): array
    {
        $out = [];
        foreach (MembershipSubmission::CATEGORIES as $category) {
            $out[$category] = self::feeFor(MembershipSubmission::TYPE_MEMBERSHIP, $category);
        }

        return $out;
    }

    /** Form => fee, for the admin screen. */
    public static function typeFeeTable(): array
    {
        $out = [];
        foreach (MembershipSubmission::TYPES as $type => $label) {
            $out[$type] = ['label' => $label, 'fee' => self::typeFee($type)];
        }

        return $out;
    }

    /* ------------------------------- Payment --------------------------------- */

    /**
     * The payment fields every form asks for once a fee is due. Kept here so the
     * three submit paths (membership application, member engagement and the
     * generic membership forms) cannot drift apart.
     */
    public static function paymentRules(): array
    {
        return [
            'payment_mode' => 'required|in:qr,bank_transfer',
            'payment_reference' => 'required|string|max:100',
            'payment_date' => 'required|date|before_or_equal:today',
            'payment_bank' => 'nullable|string|max:255',
            'payment_screenshot' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ];
    }

    public static function paymentMessages(): array
    {
        return [
            'payment_mode.required' => 'Please choose how you paid the fee.',
            'payment_reference.required' => 'Please enter the UPI / transaction reference number.',
            'payment_date.required' => 'Please enter the date you paid.',
            'payment_date.before_or_equal' => 'The payment date cannot be in the future.',
            'payment_screenshot.required' => 'Please upload the payment screenshot or receipt.',
            'payment_screenshot.mimes' => 'The payment proof must be a PDF, JPG, JPEG or PNG file.',
            'payment_screenshot.max' => 'The payment proof must not be larger than 5 MB.',
        ];
    }

    /**
     * The forms show a human label ("UPI / QR", "Bank transfer"); the column
     * holds the short code. Normalising here keeps every form free to label the
     * choice however reads best, and anything unrecognised still fails the rule.
     */
    public static function normaliseMode(?string $value): ?string
    {
        $v = strtolower(trim((string) $value));
        if ($v === '') {
            return null;
        }
        if (str_contains($v, 'bank')) {
            return 'bank_transfer';
        }
        if (str_contains($v, 'qr') || str_contains($v, 'upi')) {
            return 'qr';
        }

        return $v;
    }

    /** Normalise the payment fields on a request before it is validated. */
    public static function prepare(\Illuminate\Http\Request $request): void
    {
        if ($request->has('payment_mode')) {
            $request->merge(['payment_mode' => self::normaliseMode($request->input('payment_mode'))]);
        }
    }

    /** The field names the payment block posts, so payloads can exclude them. */
    public static function paymentFields(): array
    {
        return ['payment_mode', 'payment_reference', 'payment_date', 'payment_bank', 'payment_screenshot'];
    }

    /**
     * The payment columns for a new submission. The amount is read from the
     * settings, never from the form, and the proof is stored outside the
     * payload so it is never served with the rest of the answers.
     */
    public static function paymentColumns(array $data, ?float $feeDue, ?string $proofPath): array
    {
        return [
            'payment_required' => $feeDue !== null,
            'payment_amount' => $feeDue,
            'payment_mode' => $data['payment_mode'] ?? null,
            'payment_reference' => isset($data['payment_reference']) ? trim((string) $data['payment_reference']) : null,
            'payment_bank' => isset($data['payment_bank']) ? trim((string) $data['payment_bank']) : null,
            'payment_date' => $data['payment_date'] ?? null,
            'payment_screenshot' => $proofPath,
        ];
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
