<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClgSkillDevelopment extends Model
{
    protected $table = "clg_skill_development";

    protected $fillable = [
        'short_name', 'department', 'course', 'duration', 'eligibility', 'certification_body',
        'deleted', 'student_fees', 'center_new_student_fees',
        'center_old_student_fees', 'consultant_fees',
    ];

    public $timestamps = false;

    /**
     * A course has many subjects (via clg_subject_old.course which stores the skill_development id).
     */
    public function subjects()
    {
        return $this->hasMany(ClgSubjectOld::class, 'course', 'id');
    }

    /**
     * A course belongs to a department through subjects.
     */
    public function department()
    {
        return $this->hasOneThrough(
            ClgDepartmentOld::class,
            ClgSubjectOld::class,
            'course',          // Foreign key on clg_subject_old
            'department',      // Local key on clg_department_old (column name)
            'id',              // Local key on clg_skill_development
            'department'       // Foreign key on clg_subject_old (department name)
        );
    }
}
