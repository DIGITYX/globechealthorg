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
        'application_no', 'applicant_enrollment_no', 'roll_no', 'applicant_first_name', 'applicant_last_name',
        'applicant_father_name', 'applicant_mother_name', 'applicant_mobile_no', 'applicant_email_id',
        'applicant_aadhaar_no', 'applicant_caste', 'applicant_gender', 'applicant_religion',
        'applicant_physicallychallenged', 'applicant_blood_grp', 'applicant_course_department',
        'applicant_course', 'applicant_course_month', 'applicant_course_session', 'applicant_course_year', 'applicant_nationality',
        'applicant_district', 'applicant_village', 'applicant_post', 'applicant_state', 'applicant_city',
        'applicant_zip', 'applicant_dob', 'applicant_profile', 'applicant_aadhaar', 'applicant_signature', 'institute_name',
        'status', 'rejected_reason', 'serial_no', 'certificate_no', 'barcode_no',
    ];

    protected function applicantFullName(): Attribute
    {
        return Attribute::get(fn() => "{$this->applicant_first_name} {$this->applicant_last_name}");
    }

    public function academicDetails()
    {
        return $this->hasOne(studentacademicdetails::class, 'student_enrollment_no_one', 'applicant_enrollment_no');
    }

    public function pgDetails()
    {
        return $this->hasOne(StudentAcademicPgDetails::class, 'student_enrollment_no_two', 'applicant_enrollment_no');
    }

    public function onlinePayment()
    {
        return $this->hasOne(StudentOnlinePayment::class, 'student_enrollment_no_three', 'applicant_enrollment_no');
    }

    public function offlinePayment()
    {
        return $this->hasOne(StudentOfflinePayment::class, 'student_enrollment_no_four', 'applicant_enrollment_no');
    }

    public function marksheets()
    {
        return $this->hasMany(MarksheetSubmit::class, 'enrollment_no', 'applicant_enrollment_no');
    }

    public function institute()
    {
        return $this->belongsTo(AddInstitute::class, 'institute_name', 'institute_name');
    }

    public function course()
    {
        return $this->belongsTo(CreateCourse::class, 'applicant_course', 'academic_course_name');
    }
}
