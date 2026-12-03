<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OldStudentfromInstituteNew226 extends Model
{
    use HasFactory;
    public $table = 'oldstudents_fromnew_institute_22_26';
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

    public function marksheets226()
    {
        return $this->hasMany(OldMarksheetSubmit226::class, 'enrollment_no', 'enrollment_no');
    }

    public function semesterStatuses226()
    {
        return $this->hasMany(OldMarksheetSemester226::class, 'enrollment_no', 'enrollment_no');
    }

    /**
     * Expected semester terms for this student's course, taken from the 22-26
     * syllabus (clg_subject_22_26.term). Matches the terms used by the marksheet
     * edit pages, so "all year marksheets approved" means every expected term
     * has an approved old_marksheet_semesters_22_26 row.
     *
     * Results are cached per (course, department) for the lifetime of the
     * request so dashboard loops over many students don't repeat the query.
     */
    protected static array $expectedTerms226Cache = [];

    public function expectedSemesterTerms226(): \Illuminate\Support\Collection
    {
        $key = ($this->old_course ?? '') . '|' . ($this->old_course_department ?? '') . '|' . ($this->old_duration ?? '');

        if (!array_key_exists($key, self::$expectedTerms226Cache)) {
            self::$expectedTerms226Cache[$key] = ClgSubject::where('deleted', 0)
                ->forCourse($this->old_course, $this->old_duration ?? null)
                ->when($this->old_course_department, function ($q, $dept) {
                    return $q->where('department', $dept);
                })
                ->pluck('term')
                ->unique()
                ->values();
        }

        return self::$expectedTerms226Cache[$key];
    }

    /**
     * True while the student still has a marksheet that needs work. The 22-26
     * syllabus (clg_subject_22_26) is not reliably populated for every course,
     * so this is status-based: pending when there is no approved semester yet or
     * any semester is pending/saved/submitted/rejected. Imported 22-26 legacy
     * students (all semesters approved) land in the result list, new admissions
     * land in the marks-entry list.
     */
    public function hasPendingMarksheets226(): bool
    {
        $statuses = $this->semesterStatuses226;

        if ($statuses->isEmpty()) {
            return true;
        }
        return $statuses->contains(fn ($s) => $s->marksheet_status !== 'approved');
    }

    public function institute()
    {
        return $this->belongsTo(AddInstitute::class, 'old_centre', 'institute_name');
    }

    public function legacySource()
    {
        return $this->belongsTo(ClgAdmission226::class, 'legacy_clg_admission_id', 'id');
    }

    protected function oldDob(): Attribute
    {
        return Attribute::get(fn($value) => $value ? Carbon::parse($value)->format('d-m-Y') : null);
    }
}
