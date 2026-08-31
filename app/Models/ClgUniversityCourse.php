<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClgUniversityCourse extends Model
{
    use HasFactory;

    public $table = 'clg_university_courses';

    protected $fillable = [
        'code',
        'course',
        'duration',
        'eligibility',
        'certification_body',
        'deleted',
        'student_fees',
        'center_new_student_fees',
        'center_old_student_fees',
        'admission_fees',
        'department',
    ];

    protected $casts = [
        'deleted' => 'integer',
        'student_fees' => 'integer',
        'center_new_student_fees' => 'integer',
        'center_old_student_fees' => 'integer',
        'admission_fees' => 'integer',
    ];

    public function departmentInfo()
    {
        return $this->belongsTo(CreateDepartment::class, 'department', 'academic_department_name');
    }
}
