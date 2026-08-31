<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OnlineApplication extends Model
{
    use HasFactory;
    public $table = 'online_applications';
    protected $fillable = [
        'online_applicant_name', 'online_applicant_enrollment_no', 'roll_no', 'online_applicant_father_name',
        'online_applicant_mother_name', 'online_applicant_mobile_no', 'online_applicant_email_id',
        'online_applicant_aadhaar', 'online_applicant_caste', 'online_applicant_gender',
        'online_applicant_religion', 'online_applicant_physical_status', 'online_applicant_bg',
        'online_applicant_cd', 'online_applicant_nationality', 'online_applicant_district',
        'online_applicant_village', 'online_applicant_city', 'online_applicant_zip',
        'online_applicant_chcourse', 'online_applicant_csession', 'online_applicant_chmonths', 'online_applicant_cyear',
        'online_applicant_dob', 'online_applicant_post', 'online_applicant_state',
        'online_applicant_profile', 'online_applicant_aadhaar_document', 'online_applicant_signature',
        'online_applicant_applicstion_no', 'status', 'rejected_reason', 'applicant_institute', 'admission_pdf',
        'payment_status', 'payment_mode', 'payment_transaction_id', 'payment_document',
    ];

    public function academicDetails()
    {
        return $this->hasOne(AdmissionAcademicDetails::class, 'application_no', 'online_applicant_applicstion_no');
    }

    public function marksheets()
    {
        return $this->hasMany(MarksheetSubmit::class, 'enrollment_no', 'online_applicant_enrollment_no');
    }

    public function institute()
    {
        return $this->belongsTo(AddInstitute::class, 'applicant_institute', 'institute_name');
    }

    public function course()
    {
        return $this->belongsTo(CreateCourse::class, 'online_applicant_chcourse', 'academic_course_name');
    }
}
