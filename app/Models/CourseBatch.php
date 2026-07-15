<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CourseBatch extends Model
{
    use HasFactory;
    protected $fillable = ['department', 'course', 'session', 'batch_month', 'status'];

    public function departmentInfo()
    {
        return $this->belongsTo(CreateDepartment::class, 'department', 'academic_department_name');
    }

    public function courseInfo()
    {
        return $this->belongsTo(CreateCourse::class, 'course', 'academic_course_name');
    }
}