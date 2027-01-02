<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class AddInstitute extends Authenticatable
{
    use HasFactory;
    public $table = 'add_institute';
    protected $fillable = [
        'institute_name', 'institute_email', 'institute_date',
        'institute_end_date', 'password', 'password_show', 'institute_code',
        'institute_logo', 'institute_phone', 'institute_address',
        'institute_state', 'institute_district', 'institute_city', 'institute_pin',
        'institute_years', 'institute_status', 'center_fee_type',
        'old_fee_type', 'old_center_fee_type', 'fee_226_type',
        'head_name', 'head_aadhaar', 'head_pan', 'head_document', 'head_pic', 'head_position',
    ];
    
    /**
     * Never sent out in JSON or an array.
     *
     * GetInstitute returns the whole model, so every Edit Institute click was
     * handing the browser the centre's bcrypt hash AND, in password_show, its
     * password in clear. No JavaScript on the page ever read either one.
     */
    protected $hidden = ['password', 'password_show', 'remember_token'];

    protected $casts = [
        'institute_date' => 'date',
        'institute_end_date' => 'date',
    ];

    /**
     * The password just generated for a brand-new centre, so the admin can be
     * shown it once. A declared property, not an attribute, so Eloquent never
     * writes it to the table.
     */
    public ?string $plainPassword = null;

    /**
     * Next free centre code (SDI + 5 digits). One implementation for every
     * place that mints a code: the admin's add-institute form and an approved
     * online affiliation application.
     */
    public static function nextInstituteCode(): string
    {
        $lastInstitute = static::where('institute_code', 'LIKE', 'SDI%')
            ->orderByRaw('CAST(SUBSTRING(institute_code, 4) AS UNSIGNED) DESC')
            ->first();

        $nextNumber = $lastInstitute
            ? ((int) substr($lastInstitute->institute_code, 3)) + 1
            : 10101;

        return sprintf('SDI%05d', $nextNumber);
    }

    /**
     * Centres the public may be shown.
     *
     * `institute_status` is a string ('active' / 'inactive'), not a flag, so
     * this is the one place that spelling lives. An expired affiliation is NOT
     * filtered here: whether a lapsed centre should disappear from the public
     * locator is the office's call, made by setting its status.
     */
    public function scopePubliclyListed($query)
    {
        return $query->where('institute_status', 'active');
    }

    /**
     * Place of the centre for a public listing: the structured columns when
     * the office has filled them in, otherwise nothing. Never falls back to the
     * free-text address — that is printed separately and in full.
     */
    public function getLocationLineAttribute(): string
    {
        return collect([
            $this->institute_city,
            $this->institute_district,
            $this->institute_state,
            $this->institute_pin,
        ])->map(fn ($part) => trim((string) $part))
            ->filter()
            ->unique()
            ->implode(', ');
    }

    public function students()
    {
        return $this->hasMany(StudentPersonalDetails::class, 'institute_name', 'institute_name');
    }

    public function instituteStudents()
    {
        return $this->hasMany(InstituteStudentPersonalDetails::class, 'institute_name', 'institute_name');
    }

    public function oldStudents()
    {
        return $this->hasMany(OldStudentfromNew::class, 'old_centre', 'institute_name');
    }

    public function oldInstituteStudents()
    {
        return $this->hasMany(OldStudentfromInstituteNew::class, 'old_centre', 'institute_name');
    }

    public function onlineApplications()
    {
        return $this->hasMany(OnlineApplication::class, 'applicant_institute', 'institute_name');
    }

    public function wallet()
    {
        return $this->hasOne(InstituteWallet::class, 'institute_id');
    }

    public function walletTransactions()
    {
        return $this->hasMany(WalletTransaction::class, 'institute_id');
    }

    public function walletCreditRequests()
    {
        return $this->hasMany(WalletCreditRequest::class, 'institute_id');
    }

    public function renewalRequests()
    {
        return $this->hasMany(InstituteRenewalRequest::class, 'institute_id');
    }

    public function affiliations()
    {
        return $this->hasMany(InstituteAffiliation::class, 'institute_id');
    }

    /** The online affiliation application this institute was approved from. */
    public function affiliationApplication()
    {
        return $this->hasOne(AffiliationApplication::class, 'institute_id');
    }

    /**
     * Public URL of one of the head's documents.
     *
     * The institute's own column wins. Institutes created by approving an
     * online affiliation application never get the Aadhaar / PAN columns
     * filled in — those documents stay on the application ("Photo ID & Address
     * Proof of Head Management" and "PAN Card of the Institute") — so fall back
     * to the linked application instead of showing "Not uploaded".
     */
    public function headDocumentUrl(string $field): ?string
    {
        $folder = $field === 'head_pic' ? 'institute_head_pics/' : 'institute_head_docs/';
        $path = $this->{$field} ? trim((string) $this->{$field}) : null;

        if ($path === null) {
            $application = $this->affiliationApplication;
            $path = match ($field) {
                'head_aadhaar' => $application?->filesFor('d_headid')[0] ?? null,
                'head_pan' => $application?->filesFor('d_pan')[0] ?? null,
                'head_pic' => $application?->filesFor('head_photo')[0] ?? null,
                default => null,
            };

            // Application files already carry their own folder.
            $folder = '';
        }

        if ($path === null || $path === '') {
            return null;
        }

        // Older rows kept only the bare file name.
        if ($folder !== '' && !str_contains($path, '/')) {
            $path = $folder . $path;
        }

        return '/storage/' . ltrim($path, '/');
    }

    public function legacyData()
    {
        return $this->hasMany(InstituteLegacyData::class, 'institute_id');
    }

    /**
     * Extract the latest affiliation info from legacy data.
     * When an institute renews, their center code becomes the renew_affiliation_no
     * and the expiry becomes the renewal_date.
     *
     * @return array|null  [old_center_code, latest_center_code, affiliation_no,
     *                      renew_affiliation_no, affiliation_date, expiry_date]
     */
    public function getLegacyAffiliationInfo(): ?array
    {
        $legacyData = $this->legacyData;
        if ($legacyData->isEmpty()) {
            return null;
        }

        $affiliationNo = null;
        $renewAffiliationNo = null;
        $affiliationDate = null;
        $renewalDate = null;
        $centerCode = null;

        foreach ($legacyData as $item) {
            switch ($item->field_type) {
                case 'affiliation_no':
                    $affiliationNo = $item->value;
                    break;
                case 'renew_affiliation_no':
                    $renewAffiliationNo = $item->value;
                    break;
                case 'affiliation_date':
                    $affiliationDate = $item->value;
                    break;
                case 'renewal_date':
                    $renewalDate = $item->value;
                    break;
                case 'center_code':
                    $centerCode = $item->value;
                    break;
            }
        }

        // Latest center code = renew_affiliation_no if renewed, else affiliation_no
        $latestCenterCode = $renewAffiliationNo ?? $affiliationNo;

        return [
            'old_center_code'       => $centerCode,
            'latest_center_code'    => $latestCenterCode,
            'affiliation_no'        => $affiliationNo,
            'renew_affiliation_no'  => $renewAffiliationNo,
            'affiliation_date'      => $affiliationDate,
            'expiry_date'           => $renewalDate,
        ];
    }
}
