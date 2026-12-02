<?php

/*
|--------------------------------------------------------------------------
| Institute branding helpers (SaaS)
|--------------------------------------------------------------------------
| Views call these with the original GAHSC value. For the primary institute
| (or with tenancy off) that exact value is returned, so GAHSC pages stay
| byte-for-byte the same; other institutes get their own name, colours,
| contacts and logo.
*/

use App\Support\Tenancy\TenantManager;

if (!function_exists('brand_tenant')) {
    /** The current institute when it is NOT the primary one, else null. */
    function brand_tenant(): ?App\Models\Platform\Tenant
    {
        $t = TenantManager::current();

        return $t && !$t->is_primary ? $t : null;
    }
}

if (!function_exists('brand')) {
    /** Brand colour: primary, accent, primary_dark, soft, orange, text_alt. */
    function brand(string $key, string $original): string
    {
        $t = brand_tenant();
        if (!$t) {
            return $original;
        }
        $p = $t->primary_color ?: '#7A0202';
        $a = $t->accent_color ?: '#FBD13A';

        return match ($key) {
            'primary' => $p,
            'accent' => $a,
            'primary_dark' => brand_mix($p, '#000000', 0.25),
            'soft' => brand_mix($a, '#FFFFFF', 0.75),
            'orange' => brand_mix($a, $p, 0.30),
            'text_alt' => brand_mix($p, '#000000', 0.10),
            default => $original,
        };
    }
}

if (!function_exists('brand_mix')) {
    /** Mix colour $a towards $b by $amount (0..1). */
    function brand_mix(string $a, string $b, float $amount): string
    {
        $x = sscanf(ltrim($a, '#'), '%02x%02x%02x');
        $y = sscanf(ltrim($b, '#'), '%02x%02x%02x');
        if (!$x || !$y || in_array(null, $x, true) || in_array(null, $y, true)) {
            return $a;
        }
        $c = array_map(fn ($i) => (int) round($x[$i] + ($y[$i] - $x[$i]) * $amount), [0, 1, 2]);

        return sprintf('#%02X%02X%02X', ...$c);
    }
}

if (!function_exists('org_name')) {
    function org_name(string $original): string
    {
        $t = brand_tenant();
        if (!$t) {
            return $original;
        }

        return $original === mb_strtoupper($original) ? mb_strtoupper($t->name) : $t->name;
    }
}

if (!function_exists('org_short')) {
    function org_short(string $original): string
    {
        $t = brand_tenant();

        return $t ? ($t->short_name ?: strtoupper($t->slug)) : $original;
    }
}

if (!function_exists('org_contact')) {
    /** email, phone or website of the institute (empty when it has none). */
    function org_contact(string $key, string $original): string
    {
        $t = brand_tenant();
        if (!$t) {
            return $original;
        }

        return match ($key) {
            'email' => (string) $t->contact_email,
            'phone' => (string) $t->contact_phone,
            'website' => (string) ($t->primaryDomain() ?? ''),
            'address' => (string) $t->address,
            default => '',
        };
    }
}

if (!function_exists('brand_asset')) {
    /** A GAHSC logo / banner image, or the institute's own logo. */
    function brand_asset(string $path): string
    {
        $t = brand_tenant();
        if (!$t) {
            return asset($path);
        }
        if ($t->logo_path) {
            return asset('storage/' . ltrim($t->logo_path, '/'));
        }

        return asset('assets/images/institute-default-logo.svg');
    }
}

if (!function_exists('org_text')) {
    /** A fixed GAHSC sentence (e.g. a class constant) with the institute's own name and contacts. */
    function org_text(string $text): string
    {
        $t = brand_tenant();
        if (!$t) {
            return $text;
        }
        $text = preg_replace_callback('/Globe Allied Healthcare Skill Council/i', fn ($m) => org_name($m[0]), $text);
        $text = preg_replace('/(?<![A-Za-z0-9_])GAHSC(?![A-Za-z0-9_])/', org_short('GAHSC'), $text);
        $text = preg_replace('/An Autonomous Council Registered by Government of India/i', (string) $t->tagline, $text);
        $text = preg_replace('/Ground Floor, Right Side Block,\s*\[4 No\. Debinibas Road\]\([^)]*\), Motijheel,\s*Telipukur, Dumdum, Kolkata\s*[\x{2013}-]\s*700074,\s*West Bengal, India/iu', (string) $t->address, $text);
        $text = preg_replace('/(\+91(?:\s|%20|-)?)?9(?:\s|%20)?4(?:\s|%20)?3(?:\s|%20)?2(?:\s|%20)?7(?:\s|%20)?1(?:\s|%20)?9(?:\s|%20)?7(?:\s|%20)?1(?:\s|%20)?3/', (string) $t->contact_phone, $text);
        $text = preg_replace('/(?<![@\w.])(?:https?:\/\/)?(?:www\.)?globechealth\.ac\.in\b/i', (string) $t->primaryDomain(), $text);
        $text = preg_replace('/Ground (?:Floor|Flr)[^<>\n]*?Kolkata\s*[\x{2013}-]\s*700074(?:,\s*West Bengal,\s*India)?/iu', (string) $t->address, $text);
        $text = preg_replace('/globechealth@gmail\.com/i', (string) $t->contact_email, $text);

        return preg_replace('/(\+91[\s-]?)?9432[\s-]?719[\s-]?713/', (string) $t->contact_phone, $text);
    }
}

if (!function_exists('brand_rgb')) {
    /** "r, g, b" of a brand colour, for rgba(...). */
    function brand_rgb(string $key, string $original): string
    {
        if (!brand_tenant()) {
            return $original;
        }
        $hex = brand($key, '#000000');
        [$r, $g, $b] = sscanf(ltrim($hex, '#'), '%02x%02x%02x');

        return $r . ', ' . $g . ', ' . $b;
    }
}

if (!function_exists('org_tagline')) {
    /** GAHSC's legal status line, or the institute's own tagline (may be empty). */
    function org_tagline(string $original): string
    {
        $t = brand_tenant();

        return $t ? (string) $t->tagline : $original;
    }
}
