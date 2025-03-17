<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OnlineApplication extends Model
{
    use HasFactory;
    public $table = 'online_applications';
    public $timestamps = false;
    protected $fillable = [
        'online_applicant_name',
        'online_applicant_enrollment_no',
        'online_applicant_father_name',
        'online_applicant_mother_name',
        'online_applicant_mobile_no',
        'online_applicant_email_id',
        'online_applicant_aadhaar',
        'online_applicant_caste',
        'online_applicant_gender',
        'online_applicant_religion',
        'online_applicant_physical_status',
        'online_applicant_bg',
        'online_applicant_cd',
        'online_applicant_nationality',
        'online_applicant_district',
        'online_applicant_village',
        'online_applicant_city',
        'online_applicant_zip',
    ];
}
