<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InstituteStudentPersonalDetails extends Model
{
    use HasFactory;
    public $table = 'institutestudentpersonaldetails';
    protected $fillable = [
        'application_no', 'applicant_enrollment_no', 'roll_no', 'applicant_first_name', 'applicant_last_name',
        'applicant_father_name', 'applicant_mother_name', 'applicant_mobile_no', 'applicant_email_id',
        'applicant_aadhaar_no', 'applicant_caste', 'applicant_gender', 'applicant_religion',
        'applicant_physicallychallenged', 'applicant_blood_grp', 'applicant_course_department',
        'applicant_course', 'applicant_course_month', 'applicant_course_session', 'applicant_course_year', 'applicant_nationality',
        'applicant_district', 'applicant_village', 'applicant_post', 'applicant_state', 'applicant_city',
        'applicant_zip', 'applicant_dob', 'applicant_profile', 'applicant_aadhaar',
        'institute_name', 'status', 'marksheet_status', 'rejected_reason', 'marksheet_rejected_reason', 'applicant_signature', 'id_card_path',
        'category_document', 'disability_document',
    ];

    public function marksheets()
    {
        return $this->hasMany(MarksheetSubmit::class, 'enrollment_no', 'applicant_enrollment_no');
    }

    public function semesterStatuses()
    {
        return $this->hasMany(MarksheetSemester::class, 'enrollment_no', 'applicant_enrollment_no');
    }

    public function institute()
    {
        return $this->belongsTo(AddInstitute::class, 'institute_name', 'institute_name');
    }

    public function course()
    {
        return $this->belongsTo(CreateCourse::class, 'applicant_course', 'academic_course_name');
    }

    public function onlinePayment()
    {
        return $this->hasOne(StudentOnlinePayment::class, 'student_enrollment_no_three', 'applicant_enrollment_no');
    }

    public function offlinePayment()
    {
        return $this->hasOne(StudentOfflinePayment::class, 'student_enrollment_no_four', 'applicant_enrollment_no');
    }

    /**
     * True while at least one expected semester marksheet still needs work.
     * False when every expected term already has an approved marksheet.
     */
    public function hasPendingMarksheets(): bool
    {
        $expectedTerms = $this->expectedSemesterTerms();
        $statuses = $this->semesterStatuses;

        if ($expectedTerms->isNotEmpty()) {
            $approvedYears = $statuses->where('marksheet_status', 'approved')->pluck('syllabus_year');
            return $expectedTerms->diff($approvedYears)->isNotEmpty();
        }

        if ($statuses->isEmpty()) {
            return true;
        }
        return $statuses->contains(fn ($s) => $s->marksheet_status !== 'approved');
    }

    /**
     * Expected semester/year labels from the course syllabus.
     */
    public function expectedSemesterTerms()
    {
        $course = $this->course;
        if (!$course) {
            return collect();
        }
        return $course->syllabuses()
            ->orderBy('year')
            ->orderBy('semester')
            ->get()
            ->groupBy(fn ($s) => $s->semester ?: ($s->year ?: 'Final'))
            ->keys();
    }
}
