<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CreateCourse extends Model
{
    use HasFactory;
    public $table = 'create_courses';
    protected $fillable = [
        'department', 'choose_course', 'academic_course_name', 'academic_course_short_name',
        'choose_eligibility', 'choose_duration', 'course_hours', 'course_level', 'choose_sem_or_year', 'choose_sem_or_year_count',
        'academic_admission_fees', 'academic_registration_fees', 'academic_semoryearly_fees',
        'academic_total_fees',
        'programme_overview', 'programme_objectives', 'learning_outcomes',
        'career_opportunities', 'employment_sectors',
    ];

    public function departmentInfo()
    {
        return $this->belongsTo(CreateDepartment::class, 'department', 'academic_department_name');
    }

    public function syllabuses()
    {
        return $this->hasMany(Syllabus::class, 'course', 'academic_course_name');
    }

    public function students()
    {
        return $this->hasMany(StudentPersonalDetails::class, 'applicant_course', 'academic_course_name');
    }

    public function instituteStudents()
    {
        return $this->hasMany(InstituteStudentPersonalDetails::class, 'applicant_course', 'academic_course_name');
    }

    public function oldStudents()
    {
        return $this->hasMany(OldStudentfromNew::class, 'old_course', 'academic_course_name');
    }

    public function oldInstituteStudents()
    {
        return $this->hasMany(OldStudentfromInstituteNew::class, 'old_course', 'academic_course_name');
    }

    public function timetables()
    {
        return $this->hasMany(Timetable::class, 'course', 'academic_course_name');
    }
}
