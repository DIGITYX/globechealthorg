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

    /** Everything the certificate and ID card pages print. */
    public static function documentData(object $fellow): array
    {
        $s = self::settings();
        $signs = self::signatories();
        $cardSign = collect($signs)->firstWhere('slot', (int) $s['card_sign_slot']) ?? ($signs[0] ?? null);

        return [
            'fellow' => $fellow, 's' => $s, 'signatories' => $signs, 'cardSign' => $cardSign, 'stamp' => self::stamp(),
            'qr' => self::qrSvg(self::verifyUrl($fellow)), 'photo' => self::photoUrl($fellow),
            'org' => org_name('Globe Allied Healthcare Skill Council'), 'short' => strtoupper(org_short('GAHSC')),
            'address' => org_contact('address', 'Ground Floor, Right Side Block, 4 No. Debinibas Road, Motijheel, Telipukur, Dumdum, Kolkata, West Bengal, India'),
            'addressShort' => org_contact('address', 'Ground Floor, 4 Debinibas Road, Motijheel, Dumdum, Kolkata, West Bengal'),
            'email' => org_contact('email', 'globechealth@gmail.com'),
            'phone' => org_contact('phone', '+91 94327 19713'),
            'website' => org_contact('website', self::website()),
        ];
    }

    /* ---------------- Admissions (online / centre / admin), like New Students ---------------- */

    /** Admin bell: a new application is waiting (opens the review page inside the dashboard). */
    public static function notifyNewApplication(int $id, string $name, ?string $course, string $from): void
    {
        $path = (string) parse_url(route('fellowship-show', $id), PHP_URL_PATH);
        \App\Support\Notify::admin('Fellowship application: ' . $name, trim(($course ?: 'Fellowship') . ' · ' . $from), route('admindashboard') . '#open=' . rawurlencode($path), 'award');
    }

    /** Email the applicant when the application is approved or rejected (only when there is an email). */
    public static function mailDecision(object $f, bool $approved): void
    {
        $f = DB::table('fellows')->where('id', $f->id)->first() ?? $f;
        $next = $approved
            ? ($f->source === 'centre' ? 'Your study centre will give you the Fellowship Certificate and ID Card.' : 'The Council will issue your Fellowship Certificate and Fellowship ID Card.')
            : null;
        \App\Support\FormNotifier::statusChanged('Fellowship application', $approved, $f->email, $f->name, $f->application_no,
            $approved ? ['Fellowship ID' => $f->fellow_no, 'Fellowship' => $f->fellowship_course, 'Verify online' => $f->verify_token ? self::verifyUrl($f) : null] : ['Fellowship' => $f->fellowship_course],
            $approved ? null : $f->reject_reason, $next);
    }

    public const SOURCES = ['online' => 'Online', 'centre' => 'Centre', 'admin' => 'Admin entry'];

    /** Has the certificate numbers (approved, possibly revoked later)? */
    public static function issued(object $f): bool
    {
        return in_array($f->status, ['active', 'revoked'], true) && $f->certificate_no;
    }

    /** Application number given when an application is made, e.g. FA26004217. */
    public static function newApplicationNo(): string
    {
        do {
            $no = 'FA' . now()->format('y') . str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        } while (DB::table('fellows')->where('application_no', $no)->exists());

        return $no;
    }

    /** The course fee an online applicant pays (the course's total fee). */
    public static function courseFee(?string $course): float
    {
        if (!$course) {
            return 0.0;
        }

        return (float) (DB::table('create_courses')->where('academic_course_name', $course)->value('academic_total_fees') ?? 0);
    }

    /**
     * The fee charged to a centre's wallet when its fellowship admission is approved:
     * the centre's fee tier for the course (Center fee), else the course's total fee.
     */
    public static function centreFee(?object $institute, ?string $course): float
    {
        if (!$institute || !$course) {
            return 0.0;
        }
        $row = \App\Models\CenterFee::feeRowFor($course);
        if ($row) {
            $tier = match ($institute->center_fee_type ?? null) {
                'center1' => $row->center_fee1,
                'center2' => $row->center_fee2,
                'center3' => $row->center_fee3,
                default => null,
            };
            if ($tier !== null) {
                return (float) $tier;
            }
        }

        return self::courseFee($course);
    }

    public const MARITAL_STATUSES = ['Unmarried', 'Married', 'Widowed', 'Divorced', 'Separated'];

    public const CASTES = ['Unreserved' => 'General (GEN)', 'SC' => 'SC', 'ST' => 'ST', 'OBC' => 'OBC', 'EWS' => 'General – EWS'];

    public const RELIGIONS = ['Hindu', 'Muslim', 'Christian', 'Sikh', 'Jain', 'Buddhist', 'Parsi', 'Jews', 'Others'];

    public const NATIONALITIES = ['India' => 'Indian', 'Bangladesh' => 'Bangladeshi', 'Nepal' => 'Nepali', 'Others' => 'Others'];

    public const BLOOD_GROUPS = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];

    /**
     * Academic qualifications asked for on the application, in the order they
     * are shown. A fellowship applicant is a working professional, so the rows
     * run from school to doctorate and every one of them is optional: the
     * applicant fills in what applies. The key is what is stored in the
     * `academics` JSON column.
     */
    public const QUALIFICATIONS = [
        'tenth'        => 'Std. 10th (Secondary)',
        'twelfth'      => 'Std. 12th (Higher Secondary)',
        'graduation'   => 'Graduation / Diploma',
        'post'         => 'Post Graduation',
        'doctorate'    => 'Doctorate / Fellowship',
        'professional' => 'Professional qualification',
    ];

    /** The fields each qualification row holds. */
    public const QUALIFICATION_FIELDS = ['degree', 'institution', 'board', 'year', 'marks_obtained', 'marks_total', 'percentage', 'document'];

    /**
     * Fields every application has (online, centre and admin forms).
     *
     * $strict is for the public website form, which asks for the same details as
     * the New Student online admission form. The centre and admin forms share
     * the same fields but leave them optional, so the office can still enter a
     * fellow whose older record is incomplete.
     */
    public static function applicantRules(bool $photoRequired, bool $strict = false): array
    {
        $courses = self::courses()->all();
        $need = fn (string $rest) => ($strict ? 'required|' : 'nullable|') . $rest;

        return [
            'name' => 'required|string|max:150',
            'father_name' => $need('string|max:150'),
            'mother_name' => $need('string|max:150'),
            'gender' => ($strict ? 'required|' : 'nullable|') . 'in:male,female,other',
            'dob' => ($strict ? 'required|' : 'nullable|') . 'date|before:-18 years',
            'marital_status' => ($strict ? 'required|' : 'nullable|') . \Illuminate\Validation\Rule::in(self::MARITAL_STATUSES),
            'caste' => ($strict ? 'required|' : 'nullable|') . \Illuminate\Validation\Rule::in(array_keys(self::CASTES)),
            'religion' => ($strict ? 'required|' : 'nullable|') . \Illuminate\Validation\Rule::in(self::RELIGIONS),
            'nationality' => ($strict ? 'required|' : 'nullable|') . \Illuminate\Validation\Rule::in(array_keys(self::NATIONALITIES)),
            'physically_challenged' => ($strict ? 'required|' : 'nullable|') . 'in:YES,NO',
            'blood_group' => ($strict ? 'required|' : 'nullable|') . \Illuminate\Validation\Rule::in(self::BLOOD_GROUPS),
            'aadhaar_no' => [$strict ? 'required' : 'nullable', 'digits:12'],
            'email' => ($strict ? 'required|' : 'nullable|') . 'email|max:150',
            'mobile' => ['required', 'regex:/^[0-9+\-\s]{10,15}$/'],
            'whatsapp' => ['nullable', 'regex:/^[0-9+\-\s]{10,15}$/'],
            'village' => $need('string|max:150'),
            'post_office' => $need('string|max:150'),
            'district' => $need('string|max:100'),
            'city' => $need('string|max:100'),
            'state' => $need('string|max:100'),
            'pin_code' => [$strict ? 'required' : 'nullable', 'digits:6'],
            'address' => 'nullable|string|max:500',
            'photo' => [$photoRequired ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'signature' => [$strict ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'aadhaar_doc' => [$strict ? 'required' : 'nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
            'cv_document' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:4096',
            'fellowship_course' => $courses ? ['required', \Illuminate\Validation\Rule::in($courses)] : 'nullable|string|max:200',
            'field' => 'required|string|max:200',
            'designation' => 'nullable|string|max:200',
            'qualification' => 'nullable|string|max:200',
            'organisation' => 'nullable|string|max:200',
            'experience_years' => 'nullable|integer|min:0|max:70',
            // Academic qualifications: every row optional, but a row that has
            // any detail in it must have a readable year and sane marks.
            'academics' => 'nullable|array',
            'academics.*.degree' => 'nullable|string|max:200',
            'academics.*.institution' => 'nullable|string|max:200',
            'academics.*.board' => 'nullable|string|max:200',
            'academics.*.year' => 'nullable|digits:4|integer|min:1950|max:' . (int) date('Y'),
            'academics.*.marks_obtained' => 'nullable|numeric|min:0|max:100000',
            'academics.*.marks_total' => 'nullable|numeric|min:1|max:100000',
            'academics.*.document' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'registration_no' => 'nullable|string|max:80',
            'registration_council' => 'nullable|string|max:150',
            'experience_document' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'professional_document' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'reference_through' => 'nullable|string|max:150',
            'reference_contact' => ['nullable', 'regex:/^[0-9+\-\s]{10,15}$/'],
        ];
    }

    /**
     * Store each qualification row's certificate and return the rows as JSON,
     * ready for the `academics` column. Rows with nothing in them are dropped,
     * so an applicant who fills in two rows does not get six empty ones.
     *
     * $existing (an earlier academics JSON) keeps a certificate already on file
     * when the form is re-submitted without re-uploading it.
     */
    public static function academicsJson(\Illuminate\Http\Request $request, ?string $existing = null): ?string
    {
        $old = $existing ? (json_decode($existing, true) ?: []) : [];
        $rows = (array) $request->input('academics', []);
        $out = [];

        foreach (self::QUALIFICATIONS as $key => $label) {
            $row = (array) ($rows[$key] ?? []);
            $kept = [];
            foreach (self::QUALIFICATION_FIELDS as $f) {
                if ($f === 'document') {
                    continue;
                }
                $v = trim((string) ($row[$f] ?? ''));
                if ($v !== '') {
                    $kept[$f] = $v;
                }
            }

            $file = $request->file("academics.$key.document");
            if ($file) {
                $kept['document'] = $file->store('fellowship_docs', 'public');
            } elseif (!empty($old[$key]['document'])) {
                $kept['document'] = $old[$key]['document'];
            }

            if ($kept) {
                // Percentage is worked out when both marks are given, so the
                // number on the record always agrees with the marks beside it.
                $got = isset($kept['marks_obtained']) ? (float) $kept['marks_obtained'] : null;
                $tot = isset($kept['marks_total']) ? (float) $kept['marks_total'] : null;
                if ($got !== null && $tot !== null && $tot > 0) {
                    $kept['percentage'] = round($got / $tot * 100, 2);
                }
                $kept['label'] = $label;
                $out[$key] = $kept;
            }
        }

        return $out ? json_encode($out, JSON_UNESCAPED_UNICODE) : null;
    }

    public static function applicantLabels(): array
    {
        return ['field' => 'field of excellence', 'fellowship_course' => 'fellowship course', 'dob' => 'date of birth',
            'cv_document' => 'CV / supporting document', 'aadhaar_no' => 'Aadhaar number', 'aadhaar_doc' => 'Aadhaar card copy',
            'father_name' => "father's name", 'mother_name' => "mother's name", 'pin_code' => 'PIN code',
            'physically_challenged' => 'physically challenged', 'post_office' => 'post office'];
    }

    /**
     * Turn the validated input into the columns of the fellows table: the file
     * uploads and the raw Aadhaar number are taken out (only the last four
     * digits are kept), and the postal parts are joined into one address line
     * for the places that print it.
     */
    public static function applicantColumns(array $data): array
    {
        $aadhaar = preg_replace('/\D+/', '', (string) ($data['aadhaar_no'] ?? ''));
        unset($data['photo'], $data['signature'], $data['aadhaar_doc'], $data['cv_document'], $data['aadhaar_no'],
            $data['declaration'], $data['cf-turnstile-response'], $data['website'],
            // Handled separately: the rows become the academics JSON, and these
            // two are files whose stored paths are set by the controller.
            $data['academics'], $data['experience_document'], $data['professional_document']);
        if ($aadhaar !== '') {
            $data['aadhaar_last4'] = substr($aadhaar, -4);
        }
        $parts = array_filter([$data['village'] ?? null, $data['post_office'] ?? null, $data['city'] ?? null,
            $data['district'] ?? null, $data['state'] ?? null, $data['pin_code'] ?? null], fn ($p) => trim((string) $p) !== '');
        if ($parts && trim((string) ($data['address'] ?? '')) === '') {
            $data['address'] = substr(implode(', ', $parts), 0, 500);
        }

        return $data;
    }

    /**
     * Approve an application: charge the centre's wallet (centre applications), then give the
     * Fellowship ID, certificate number, membership number and QR link. Throws
     * InsufficientWalletBalanceException (nothing is saved) when the wallet is short.
     */
    public static function approve(object $f, string $byType, ?int $byId): void
    {
        DB::transaction(function () use ($f, $byType, $byId) {
            $row = DB::table('fellows')->where('id', $f->id)->lockForUpdate()->first();
            if (!$row || $row->status !== 'pending') {
                return;
            }
            $s = self::settings();
            $update = [];
            if ($row->source === 'centre' && $row->institute_id) {
                $fee = self::centreFee(\App\Models\AddInstitute::find($row->institute_id), $row->fellowship_course);
                $update['fee_amount'] = $fee;
                if ($fee > 0) {
                    $txn = (new \App\Services\WalletService())->debit((int) $row->institute_id, $fee, 'fellowship_admission_institute', (string) $row->application_no, $byType, $byId, 'Fellowship: ' . $row->name);
                    $update['wallet_txn_id'] = $txn->id;
                    $update['payment_mode'] = 'wallet';
                }
            }
            $conferred = $row->conferred_on ?: now()->toDateString();
            [$seq, $fellowNo, $certNo, $memberNo] = self::nextNumbers((int) Carbon::parse($conferred)->format('Y'));
            DB::table('fellows')->where('id', $row->id)->update($update + [
                'seq' => $seq, 'fellow_no' => $fellowNo, 'certificate_no' => $certNo,
                'membership_no' => $row->membership_no ?: $memberNo,
                'verify_token' => $row->verify_token ?: self::newToken(),
                'conferred_on' => $conferred,
                'place_of_issue' => $row->place_of_issue ?: $s['place_of_issue'],
                'fellowship_type' => $row->fellowship_type ?: $s['fellowship_type'],
                'card_valid_until' => $row->card_valid_until ?: Carbon::parse($conferred)->addYears(max(1, (int) $s['card_years']))->subDay()->toDateString(),
                'status' => 'active', 'reject_reason' => null,
                'approved_at' => now(), 'approved_by' => $byId, 'updated_at' => now(),
            ]);
        });
    }
}
