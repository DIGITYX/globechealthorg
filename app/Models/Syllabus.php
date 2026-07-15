<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Syllabus extends Model
{
    use HasFactory;
    public $table = 'syllabus';
    public $timestamps = false;
    protected $fillable = [
        'department', 'course', 'year', 'semester', 'subject_name',
        'subject_code',
        'theory_max_marks', 'theory_max_hours', 'practical_max_marks',
        'practical_max_hours', 'topic',
    ];

    public function courseInfo()
    {
        return $this->belongsTo(CreateCourse::class, 'course', 'academic_course_name');
    }

    public function departmentInfo()
    {
        return $this->belongsTo(CreateDepartment::class, 'department', 'academic_department_name');
    }
}
