<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CreateCourse extends Model
{
    use HasFactory;
    public $table = 'create_courses';
    public $timestamps = false;
    protected $fillable = [
        'choose_course',
        'academic_course_name',
        'academic_course_short_name',
        'choose_eligibility',
        'choose_duration',
        'choose_sem_or_year',
        'choose_sem_or_year_count',
        'academic_admission_fees',
        'academic_registration_fees',
        'academic_semoryearly_fees',
        'academic_total_fees',
    ];
}
