<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClgDepartment226 extends Model
{
    protected $table = "clg_department_22_26";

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
        return $this->hasMany(ClgSubject226::class, 'department', 'department');
    }

    /**
     * A department has many courses/skills (via department name on subjects).
     */
    public function courses()
    {
        return $this->hasManyThrough(
            ClgSkillDevelopment226::class,
            ClgSubject226::class,
            'department',      // Foreign key on clg_subject_22_26
            'id',              // Foreign key on clg_skill_development_22_26
            'department',      // Local key on clg_department_22_26
            'course'           // Local key on clg_subject_22_26 (references clg_skill_development_22_26.id)
        );
    }
}
