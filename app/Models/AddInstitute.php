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
        'institute_years', 'institute_status', 'center_fee_type',
        'old_fee_type', 'old_center_fee_type', 'fee_226_type',
        'head_name', 'head_aadhaar', 'head_pan', 'head_document', 'head_pic', 'head_position',
    ];
    
    protected $casts = [
        'institute_date' => 'date',
        'institute_end_date' => 'date',
    ];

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
