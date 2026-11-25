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
        // Fields of the printed "Application for Admission" form.
        'admission_type', 'semester_applied', 'marital_status', 'whatsapp_no', 'experience',
        'reference_through', 'reference_contact', 'declaration_accepted_at',
        'payment_date', 'payment_bank', 'payment_amount',
    ];

    protected $casts = [
        'declaration_accepted_at' => 'datetime',
        'payment_date' => 'date',
    ];

    /** Choices on the printed form. */
    public const ADMISSION_TYPES = ['Fresh', 'Lateral', 'On Demand'];
    public const MARITAL_STATUSES = ['Unmarried', 'Married', 'Divorced', 'Widowed'];

    /** The student's declaration, word for word from the printed form. */
    public const DECLARATION = [
        'I do hereby declare that the statement given above is true, correct and to the best of my knowledge.',
        'I understand that the fees once paid will not be refunded.',
        'I hereby tender that I will regularly attend the classes and will maintain at least 75% attendance in my class.',
        'During the course of study I will not be in any kind of regular job either in any Govt., semi Govt. or Pvt. Authority/Co.',
        'During the course of study I will not do any other regular course from any other University/College.',
        'If I am found ineligible for admission to this course, at any stage, the aforesaid institute shall be entitled to reject my application even if my result has been finally declared and consequently such result would also be void.',
        'I will not indulge in any sort of legal cases, whether criminal/civil during the course of study.',
        'I will not involve in malpractice, misconduct, fraud in any manner during any tenure of study in the Globe Allied Healthcare Skill Council center.',
        'I have gone through the rules, regulations, and educational programs offered by the said institute.',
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
