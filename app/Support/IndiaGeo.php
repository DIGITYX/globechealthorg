<?php

namespace App\Support;

/**
 * One list of Indian states and union territories.
 *
 * The admission forms each carried their own inline array (28 states, no union
 * territories), so a centre in Delhi or Chandigarh could not be recorded. This
 * is the single source for every dropdown that asks for a state: the admin
 * institute form and the public Affiliated Institutes locator use it, and the
 * older inline lists can move onto it one form at a time.
 *
 * The names are the official ones published by the Government of India; nothing
 * here is invented or abbreviated.
 */
final class IndiaGeo
{
    /** The 28 states. */
    public const STATES = [
        'Andhra Pradesh',
        'Arunachal Pradesh',
        'Assam',
        'Bihar',
        'Chhattisgarh',
        'Goa',
        'Gujarat',
        'Haryana',
        'Himachal Pradesh',
        'Jharkhand',
        'Karnataka',
        'Kerala',
        'Madhya Pradesh',
        'Maharashtra',
        'Manipur',
        'Meghalaya',
        'Mizoram',
        'Nagaland',
        'Odisha',
        'Punjab',
        'Rajasthan',
        'Sikkim',
        'Tamil Nadu',
        'Telangana',
        'Tripura',
        'Uttar Pradesh',
        'Uttarakhand',
        'West Bengal',
    ];

    /** The 8 union territories. */
    public const UNION_TERRITORIES = [
        'Andaman and Nicobar Islands',
        'Chandigarh',
        'Dadra and Nagar Haveli and Daman and Diu',
        'Delhi',
        'Jammu and Kashmir',
        'Ladakh',
        'Lakshadweep',
        'Puducherry',
    ];

    /**
     * States then union territories, each group alphabetical — the order a
     * dropdown should offer them in.
     *
     * @return list<string>
     */
    public static function states(): array
    {
        return array_merge(self::STATES, self::UNION_TERRITORIES);
    }

    /**
     * The canonical spelling of a state/UT name, or null when it is not one of
     * them. Used to keep stored values clean: a trailing space or a lowercase
     * "west bengal" must not become a second entry in the locator's dropdown.
     */
    public static function normaliseState(?string $value): ?string
    {
        $value = trim((string) $value);

        if ($value === '') {
            return null;
        }

        foreach (self::states() as $state) {
            if (strcasecmp($state, $value) === 0) {
                return $state;
            }
        }

        return null;
    }
}
