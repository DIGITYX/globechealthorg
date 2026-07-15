<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CourseContent extends Model
{
    use HasFactory;
    public $table = 'course_contents';
    public $timestamps = false;
    protected $fillable = [
        'about_course',
        'course_description',
        'course_img_tags',
        'course_img'
    ];
    public function department()
    {
        return $this->belongsTo(CreateDepartment::class, 'department', 'academic_department_name');
    }
}

