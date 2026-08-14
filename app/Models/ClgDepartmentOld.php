<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClgDepartmentOld extends Model
{
    protected $table = "clg_department_old";

    protected $fillable = [
        'department', 'department_content', 'status', 'is_visible', 'deleted',
    ];

    protected $casts = [
        'is_visible' => 'boolean',
    ];

    public $timestamps = true;
    const CREATED_AT = 'created_at';
    const UPDATED_AT = null;

    /**
     * A department has many subjects (via department name).
     */
    public function subjects()
    {
        return $this->hasMany(ClgSubjectOld::class, 'department', 'department');
    }

    /**
     * A department has many courses/skills (via department name on subjects).
     * Since clg_skill_development doesn't have a department column,
     * we access courses through subjects.
     */
    public function courses()
    {
        return $this->hasManyThrough(
            ClgSkillDevelopment::class,
            ClgSubjectOld::class,
            'department',      // Foreign key on clg_subject_old
            'id',              // Foreign key on clg_skill_development
            'department',      // Local key on clg_department_old
            'course'           // Local key on clg_subject_old (references clg_skill_development.id)
        );
    }
}
