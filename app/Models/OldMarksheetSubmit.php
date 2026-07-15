<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OldMarksheetSubmit extends Model
{
    use HasFactory;
    public $timestamps = false;
    public $table = 'old_marksheet_submits';
    protected $fillable = [
        'student_name', 'father_name', 'enrollment_no', 'course_name', 'syllabus_year',
        'subject_name', 'theory_max_marks', 'practical_max_marks', 'theory_marks',
        'practical_marks', 'total_marks', 'result', 'grade', 'grade_point',
        'exam_held_date', 'date_of_issue', 'main_dateofissue', 'main_examheld',
        'serial_no', 'bar_code',
    ];

    public function oldStudent()
    {
        return $this->belongsTo(OldStudentfromNew::class, 'enrollment_no', 'enrollment_no');
    }

    public function oldInstituteStudent()
    {
        return $this->belongsTo(OldStudentfromInstituteNew::class, 'enrollment_no', 'enrollment_no');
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
