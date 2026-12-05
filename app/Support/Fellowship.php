<?php

namespace App\Support;

use chillerlan\QRCode\Output\QRMarkupSVG;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Fellowship: numbers, wording and signatories for the Fellowship Certificate and ID Card.
 * Fellows get only these two documents (no marksheet).
 */
class Fellowship
{
    public const SIGNATORY_SLOTS = 3;

    /** Wording the office can change in Fellowship settings (key => default). */
    public static function defaults(): array
    {
        $org = org_name('Globe Allied Healthcare Skill Council');
        $short = org_short('GAHSC');

        return [
            'tagline' => '(A Global Autonomous Body for Healthcare Education & Skills Development)',
            'fellowship_type' => 'Fellow of ' . $org . ' (F' . $short . ')',
            'place_of_issue' => 'Kolkata, India',
            'card_years' => '3',
            'badge_text' => 'Empowering Healthcare Education',
            'card_motto' => 'Together for quality education & a healthier tomorrow',
            'sign_1_name' => '', 'sign_1_title' => 'Controller of Examinations', 'sign_1_image' => '',
            'sign_2_name' => '', 'sign_2_title' => 'Director (Academics)', 'sign_2_image' => '',
            'sign_3_name' => '', 'sign_3_title' => 'Registrar', 'sign_3_image' => '',
            'card_sign_slot' => '2',
        ];
    }

    public static function settings(): array
    {
        static $cache = null;
        if ($cache === null) {
            $saved = DB::table('fellowship_settings')->pluck('value', 'key')->all();
            $cache = array_merge(self::defaults(), array_filter($saved, fn ($v) => $v !== null));
        }

        return $cache;
    }

    public static function put(string $key, ?string $value): void
    {
        DB::table('fellowship_settings')->updateOrInsert(['key' => $key], ['value' => $value, 'updated_at' => now(), 'created_at' => now()]);
    }

    /**
     * Signatories printed on the certificate: name, title and a signature image URL.
     * An image uploaded in Fellowship settings wins; else the office signatures from "Add sign".
     * A slot with no name, title or signature is left out.
     */
    public static function signatories(): array
    {
        $s = self::settings();
        $sign = DB::table('add_sign')->first();
        $fallback = [1 => $sign->examination_controller ?? null, 2 => $sign->director_academics ?? null, 3 => null];
        $out = [];
        for ($i = 1; $i <= self::SIGNATORY_SLOTS; $i++) {
            $img = $s["sign_{$i}_image"] ?: ($fallback[$i] ?? null);
            $row = ['slot' => $i, 'name' => trim((string) $s["sign_{$i}_name"]), 'title' => trim((string) $s["sign_{$i}_title"]), 'image' => $img ? url('storage/' . ltrim($img, '/')) : null];
            if ($row['name'] !== '' || $row['title'] !== '' || $row['image']) {
                $out[] = $row;
            }
        }

        return $out;
    }

    /** The office stamp ("Add sign" → stamp), or null. */
    public static function stamp(): ?string
    {
        $p = DB::table('add_sign')->value('stamp_pic');

        return $p ? url('storage/' . ltrim($p, '/')) : null;
    }

    /** Next numbers for a fellow conferred in the given year: [seq, fellow_no, certificate_no, membership_no]. */
    public static function nextNumbers(int $year): array
    {
        $short = strtoupper(org_short('GAHSC'));
        $seq = (int) DB::table('fellows')->whereYear('conferred_on', $year)->lockForUpdate()->max('seq') + 1;
        // Numbers must stay unique even if a fellow's year was edited later.
        while (DB::table('fellows')->where('fellow_no', sprintf('%s/F/%d/%04d', $short, $year, $seq))->exists()) {
            $seq++;
        }

        return [$seq, sprintf('%s/F/%d/%04d', $short, $year, $seq), sprintf('%s/FF/%d/%06d', $short, $year, $seq), sprintf('%s/M/%d/%04d', $short, $year, $seq)];
    }

    public static function newToken(): string
    {
        do {
            $t = Str::lower(Str::random(24));
        } while (DB::table('fellows')->where('verify_token', $t)->exists());

        return $t;
    }

    /** Short code under the QR on the ID card, e.g. GAHSC0125. */
    public static function shortCode(object $f): string
    {
        return strtoupper(org_short('GAHSC')) . str_pad((string) $f->seq, 4, '0', STR_PAD_LEFT);
    }

    public static function verifyUrl(object $f): string
    {
        return route('fellowship-verify-show', $f->verify_token);
    }

    /** QR code (SVG markup) pointing at the public verification page. */
    public static function qrSvg(string $text): string
    {
        return (new QRCode(new QROptions(['outputInterface' => QRMarkupSVG::class, 'outputBase64' => false, 'addQuietzone' => false, 'svgAddXmlHeader' => false])))->render($text);
    }

    /** "30th June 2024" with the ordinal as <sup>. */
    public static function longDate($date): string
    {
        if (!$date) {
            return '';
        }
        $d = Carbon::parse($date);

        return $d->format('j') . '<sup>' . e($d->format('S')) . '</sup> ' . e($d->format('F Y'));
    }

    public static function photoUrl(object $f): ?string
    {
        return $f->photo ? url('storage/' . ltrim($f->photo, '/')) : null;
    }

    /** "in recognition of his / her ..." */
    public static function pronoun(object $f): string
    {
        return match ($f->gender) {
            'male' => 'his',
            'female' => 'her',
            default => 'his / her',
        };
    }

    /** Courses of the Fellowship department (for the form). */
    public static function courses()
    {
        return DB::table('create_courses')->where('department', 'like', '%ellowship%')->orderBy('academic_course_name')->pluck('academic_course_name');
    }

    /** "Fellowship in Clinical Cardiology" → "Clinical Cardiology". */
    public static function fieldFromCourse(?string $course): string
    {
        return trim((string) preg_replace('/^\s*fellowship\s+(in|of)\s+/i', '', (string) $course));
    }

    public static function website(): string
    {
        return (string) parse_url((string) config('app.url'), PHP_URL_HOST);
    }
}
