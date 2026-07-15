<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CreateDepartment extends Model
{
    use HasFactory;
    public $table = 'create_department';
    public $timestamps = false;
    protected $fillable = [
        'academic_department_name',
        'academic_department_content',
    ];

    public function courses()
    {
        return $this->hasMany(CreateCourse::class, 'department', 'academic_department_name');
    }

    public function syllabuses()
    {
        return $this->hasMany(Syllabus::class, 'department', 'academic_department_name');
    }

    public function timetables()
    {
        return $this->hasMany(Timetable::class, 'department', 'academic_department_name');
    }
}
