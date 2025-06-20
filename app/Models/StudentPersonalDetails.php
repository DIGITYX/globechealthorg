<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentPersonalDetails extends Model
{
    use HasFactory;
    public $table = 'studentpersonaldetails';
    public $timestamps = false;
    protected $fillable = [
        'application_no',
        'applicant_enrollment_no',
        'applicant_first_name',
        'applicant_last_name',
        'applicant_father_name',
        'applicant_mother_name',
        'applicant_mobile_no',
        'applicant_email_id',
        'applicant_aadhaar_no',
        'applicant_caste',
        'applicant_gender',
        'applicant_religion',
        'applicant_physicallychallenged',
        'applicant_blood_grp',
        'applicant_course_department',
        'applicant_course',
        'applicant_course_month',
        'applicant_course_session',
        'applicant_nationality',
        'applicant_district',
        'applicant_village',
        'applicant_post',
        'applicant_state',
        'applicant_city',
        'applicant_zip',
        'applicant_dob',
        'applicant_profile',
        'applicant_aadhaar',
        'institute_name',
        'status',
        'rejected_reason',
        'serial_no',
        'certificate_no',
        'barcode_no'
    ];

    protected function applicantFullName(): Attribute
    {
        return Attribute::get(
            fn() => "{$this->applicant_first_name} {$this->applicant_last_name}"
        );
    }
}
