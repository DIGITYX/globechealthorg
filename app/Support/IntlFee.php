<?php

namespace App\Support;

/**
 * Fees for students who are not in India.
 *
 * One Council rule, in one place: an international applicant pays twice what an
 * Indian applicant pays, and the amount is quoted in US dollars. It covers
 * course admissions, Fellowship, Honorary Awards and every membership
 * category, so every page that shows a fee reads the figure from here rather
 * than working it out again.
 *
 * The rupee-per-dollar rate is not in the code and not guessed: the office sets
 * it under Membership -> membership settings, and it is kept with the other fee
 * settings in membership_settings. Until it is set, pages show the doubled rupee
 * amount - which is only arithmetic - and no dollar figure at all, because a
 * made-up rate would be worse than none.
 */
final class IntlFee
{
    /** Twice the Indian fee. The Council's rule, not a setting. */
    public const MULTIPLIER = 2;

    /** Settings key holding rupees per one US dollar. */
    public const RATE_KEY = 'intl_usd_rate';

    /** Rupees per US$ 1 as the office set it, or null while it is unset. */
    public static function rate(): ?float
    {
        try {
            $raw = Membership::settings()[self::RATE_KEY] ?? null;
        } catch (\Throwable $e) {
            // A tenant database without the settings table must not take the
            // public course pages down; it simply has no rate yet.
            return null;
        }
        if ($raw === null || trim((string) $raw) === '') {
            return null;
        }
        $rate = (float) $raw;

        return $rate > 0 ? $rate : null;
    }

    /** The Indian fee cleaned up to a number, or null when there is no fee. */
    private static function inr(float|int|string|null $indianFee): ?float
    {
        if ($indianFee === null || $indianFee === '') {
            return null;
        }
        $n = (float) preg_replace('/[^0-9.]/', '', (string) $indianFee);

        return $n > 0 ? $n : null;
    }

    /** What an international applicant owes, still in rupees. */
    public static function rupees(float|int|string|null $indianFee): ?float
    {
        $n = self::inr($indianFee);

        return $n === null ? null : round($n * self::MULTIPLIER, 2);
    }

    /**
     * The same amount in whole US dollars, rounded up so the Council is never
     * short when the rate moves. Null while no rate is set.
     */
    public static function dollars(float|int|string|null $indianFee): ?int
    {
        $rupees = self::rupees($indianFee);
        $rate = self::rate();

        return ($rupees === null || $rate === null) ? null : (int) ceil($rupees / $rate);
    }

    /** "US$ 228", or "₹20,000.00" while no rate is set, or null when there is no fee. */
    public static function amount(float|int|string|null $indianFee): ?string
    {
        $usd = self::dollars($indianFee);
        if ($usd !== null) {
            return 'US$ ' . number_format($usd);
        }
        $rupees = self::rupees($indianFee);

        return $rupees === null ? null : '₹' . number_format($rupees, 2);
    }

    /** The whole sentence a page can print next to the Indian fee. */
    public static function line(float|int|string|null $indianFee): ?string
    {
        $amount = self::amount($indianFee);

        return $amount === null ? null : 'International students: ' . $amount;
    }

    /**
     * Does the doubled international fee apply to courses of this department?
     *
     * NIOS Vocational courses are run to the National Institute of Open
     * Schooling's own published fee. That fee is NIOS's to set, not the
     * Council's, so it cannot be doubled and no dollar figure is shown for those
     * courses at all - the Indian fee is the only fee there is.
     *
     * Anything else - Skill Development & Self Employment, Fellowship, the
     * awards and every membership category - carries the international fee.
     */
    public static function appliesTo(?string $department): bool
    {
        return !preg_match('/\bNIOS\b/i', (string) $department);
    }

    /**
     * The amount for one course row, or null when that course is exempt.
     * Pages that show a course fee should call this and not amount(), so the
     * exemption cannot be forgotten on one page and honoured on another.
     */
    public static function forCourse(?object $course): ?string
    {
        if ($course === null || !self::appliesTo($course->department ?? null)) {
            return null;
        }

        return self::amount($course->academic_total_fees ?? null);
    }

    /** The standing explanation, shown wherever the international amount appears. */
    public static function note(): string
    {
        return 'Applicants outside India pay twice the Indian fee. '
            . (self::rate() === null
                ? 'The amount is shown in Indian rupees until the office sets the dollar rate.'
                : 'The amount is quoted in US dollars at the Council\'s current rate of ₹'
                    . number_format(self::rate(), 2) . ' to US$ 1, and is rounded up to the whole dollar.');
    }
}
