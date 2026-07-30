<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClgSubjectOld extends Model
{
    protected $table = "clg_subject_old";

    protected $fillable = [
        'subject', 'subject_code', 'topic', 'courseName', 'department',
        'duration', 'term', 'theory_maximum_marks', 'practical_maximum_marks',
        'course', 'years', 'theory_maximum_hours', 'practical_maximum_hours',
        'status', 'deleted',
    ];

    public $timestamps = true;
    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'created_at';

    /**
     * A subject belongs to a department (via department name).
     */
    public function departmentInfo()
    {
        return $this->belongsTo(ClgDepartmentOld::class, 'department', 'department');
    }

    /**
     * A subject belongs to a course/skill development
     * (clg_subject_old.course stores clg_skill_development.id as varchar).
     */
    public function courseInfo()
    {
        return $this->belongsTo(ClgSkillDevelopment::class, 'course', 'id');
    }
}
