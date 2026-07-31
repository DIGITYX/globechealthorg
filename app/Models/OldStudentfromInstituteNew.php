<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OldStudentfromInstituteNew extends Model
{
    use HasFactory;
    public $table = 'oldstudents_fromnew_institute';
    protected $hidden = ['password', 'bar_code'];
    protected $fillable = [
        'old_name', 'old_fathername', 'old_mothername', 'old_email', 'old_mobile_number',
        'old_aadhaar_no', 'old_caste', 'old_gender', 'old_religion', 'old_physicallychallenged',
        'old_blood_grp', 'old_course_department', 'old_course', 'old_session', 'old_months',
        'old_nationality', 'old_centre', 'old_dob', 'old_profile_img', 'old_aadhaar_img',
        'old_village', 'old_post', 'old_city', 'old_district', 'old_zip', 'old_state',
        'old_class_tenschoolorinstitution', 'old_class_tenboardorcouncil', 'old_class_tenfullmarks',
        'old_class_tenmarksobtained', 'old_class_tensupporteddocument', 'old_class_professionalinstitution',
        'old_class_professionalboard', 'old_class_professionalfullmarks', 'old_class_professionalmarksobtained',
        'old_class_professionalsupporteddocument', 'applicant_transaction_id',
        'applicant_transaction_supported_document', 'applicant_transaction_supported_document_offline',
        'old_class_twschoolinstitution', 'old_class_twboardorcouncil', 'old_class_twfullmarks',
        'old_class_twmarksobtained', 'old_class_twsupporteddocument',
        'bar_code', 'serial_no', 'application_no', 'password', 'enrollment_no', 'status', 'reject_reason',
    ];

    public function marksheets()
    {
        return $this->hasMany(OldMarksheetSubmit::class, 'enrollment_no', 'enrollment_no');
    }

    public function semesterStatuses()
    {
        return $this->hasMany(OldMarksheetSemester::class, 'enrollment_no', 'enrollment_no');
    }

    public function institute()
    {
        return $this->belongsTo(AddInstitute::class, 'old_centre', 'institute_name');
    }

    public function course()
    {
        return $this->belongsTo(CreateCourse::class, 'old_course', 'academic_course_name');
    }

    protected function oldDob(): Attribute
    {
        return Attribute::get(fn($value) => $value ? Carbon::parse($value)->format('d-m-Y') : null);
    }
}
