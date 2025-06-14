<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MarksheetSubmit extends Model
{
    use HasFactory;
    public $timestamps = false;
    public $table = "marksheet_submits";
    protected $fillable = [
        'student_name',
        'father_name',
        'mother_name',
        'dob',
        'enrollment_no',
        'course_name',
        'syllabus_year',
        'subject_name',
        'theory_max_marks',
        'practical_max_marks',
        'theory_marks',
        'practical_marks',
        'total_marks',
        'result',
        'grade',
        'grade_point',
        'exam_held_date',
        'date_of_issue',
        'main_dateofissue',
        'main_examheld',
        'serial_no',
        'bar_code',
    ];
}
