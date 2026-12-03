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
        'old_blood_grp', 'old_course_department', 'old_course', 'old_session', 'old_months', 'year',
        'old_nationality', 'old_centre', 'old_dob', 'old_profile_img', 'old_aadhaar_img',
        'old_village', 'old_post', 'old_city', 'old_district', 'old_zip', 'old_state',
        'old_class_tenschoolorinstitution', 'old_class_tenboardorcouncil', 'old_class_tenfullmarks',
        'old_class_tenmarksobtained', 'old_class_tensupporteddocument', 'old_class_professionalinstitution',
        'old_class_professionalboard', 'old_class_professionalfullmarks', 'old_class_professionalmarksobtained',
        'old_class_professionalsupporteddocument', 'applicant_transaction_id',
        'applicant_transaction_supported_document', 'applicant_transaction_supported_document_offline',
        'old_class_twschoolinstitution', 'old_class_twboardorcouncil', 'old_class_twfullmarks',
        'old_class_twmarksobtained', 'old_class_twsupporteddocument',
        'bar_code', 'serial_no', 'certificate_serial_no', 'certificate_barcode', 'application_no', 'password', 'enrollment_no', 'status', 'reject_reason',
        'legacy_clg_admission_id',
        'category_document', 'disability_document',
    ];

    public function marksheets()
    {
        return $this->hasMany(OldMarksheetSubmit::class, 'enrollment_no', 'enrollment_no');
    }

    public function semesterStatuses()
    {
        return $this->hasMany(OldMarksheetSemester::class, 'enrollment_no', 'enrollment_no');
    }

    /**
     * Expected semester terms for this student's course, taken from the old
     * syllabus (clg_subject_old.term). Matches the terms used by the marksheet
     * edit pages, so "all year marksheets approved" means every expected term
     * has an approved old_marksheet_semesters row.
     *
     * Results are cached per (course, department) for the lifetime of the
     * request so dashboard loops over many students don't repeat the query.
     */
    protected static array $expectedTermsCache = [];

    public function expectedSemesterTerms(): \Illuminate\Support\Collection
    {
        $key = ($this->old_course ?? '') . '|' . ($this->old_course_department ?? '') . '|' . ($this->old_duration ?? '');

        if (!array_key_exists($key, self::$expectedTermsCache)) {
            self::$expectedTermsCache[$key] = ClgSubjectOld::where('deleted', 0)
                ->forCourse($this->old_course, $this->old_duration ?? null)
                ->when($this->old_course_department, function ($q, $dept) {
                    return $q->where('department', $dept);
                })
                ->pluck('term')
                ->unique()
                ->values();
        }

        return self::$expectedTermsCache[$key];
    }

    /**
     * True while at least one expected semester marksheet still needs work
     * (pending / saved / submitted / rejected / not created yet). False when
     * every expected term already has an approved marksheet — such students
     * belong only in the result list, not the marks-entry list.
     */
    public function hasPendingMarksheets(): bool
    {
        $expectedTerms = $this->expectedSemesterTerms();
        $statuses = $this->semesterStatuses;

        if ($expectedTerms->isNotEmpty()) {
            $approvedYears = $statuses
                ->where('marksheet_status', 'approved')
                ->pluck('syllabus_year');
            return $expectedTerms->diff($approvedYears)->isNotEmpty();
        }

        // No syllabus data for this course — treat as pending when there are no
        // semester rows at all, or any existing semester is not approved yet.
        if ($statuses->isEmpty()) {
            return true;
        }
        return $statuses->contains(fn ($s) => $s->marksheet_status !== 'approved');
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
