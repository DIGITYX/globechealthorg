<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OldMarksheetSubmit226 extends Model
{
    use HasFactory;
    public $table = 'old_marksheet_submits_22_26';
    protected $fillable = [
        'student_name', 'father_name', 'enrollment_no', 'course_name', 'syllabus_year',
        'subject_name', 'subject_code', 'theory_max_marks', 'practical_max_marks', 'theory_marks',
        'practical_marks', 'total_marks', 'result', 'grade', 'grade_point',
        'exam_held_date', 'date_of_issue', 'main_dateofissue', 'main_examheld',
        'serial_no', 'bar_code',
    ];

    public function oldStudent()
    {
        return $this->belongsTo(OldStudentfromNew226::class, 'enrollment_no', 'enrollment_no');
    }

    public function oldInstituteStudent()
    {
        return $this->belongsTo(OldStudentfromInstituteNew226::class, 'enrollment_no', 'enrollment_no');
    }

    protected function examHeldDate(): Attribute
    {
        return Attribute::get(fn($value) => $value ? Carbon::parse($value)->format('F-Y') : null);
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
