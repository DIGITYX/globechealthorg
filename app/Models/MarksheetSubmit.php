<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MarksheetSubmit extends Model
{
    use HasFactory;
    public $timestamps = false;
    public $table = 'marksheet_submits';
    protected $fillable = [
        'student_name', 'father_name', 'enrollment_no', 'course_name', 'syllabus_year',
        'subject_name', 'theory_max_marks', 'practical_max_marks', 'theory_marks',
        'practical_marks', 'total_marks', 'result', 'grade', 'grade_point',
        'exam_held_date', 'date_of_issue', 'main_dateofissue', 'main_examheld',
        'serial_no', 'bar_code',
    ];

    public function student()
    {
        return $this->belongsTo(StudentPersonalDetails::class, 'enrollment_no', 'applicant_enrollment_no');
    }

    public function onlineStudent()
    {
        return $this->belongsTo(OnlineApplication::class, 'enrollment_no', 'online_applicant_enrollment_no');
    }

    public function instituteStudent()
    {
        return $this->belongsTo(InstituteStudentPersonalDetails::class, 'enrollment_no', 'applicant_enrollment_no');
    }

    public function syllabus()
    {
        return $this->belongsTo(Syllabus::class, 'subject_name', 'subject_name');
    }

    protected function examHeldDate(): Attribute
    {
        return Attribute::get(fn($value) => $value ? Carbon::parse($value)->format('d-m-Y') : null);
    }

    protected function dateOfIssue(): Attribute
    {
        return Attribute::get(fn($value) => $value ? Carbon::parse($value)->format('d-m-Y') : null);
    }

    protected function mainDateofissue(): Attribute
    {
        return Attribute::get(fn($value) => $value ? Carbon::parse($value)->format('d-m-Y') : null);
    }

    protected function mainExamheld(): Attribute
    {
        return Attribute::get(fn($value) => $value ? Carbon::parse($value)->format('M, Y') : null);
    }
}
