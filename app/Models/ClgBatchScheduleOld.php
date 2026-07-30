<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClgBatchScheduleOld extends Model
{
    protected $table = "batch_schedule_old";

    protected $fillable = [
        'department', 'course', 'session', 'batch_month', 'status',
    ];

    public $timestamps = true;
    const CREATED_AT = 'created_at';
    const UPDATED_AT = null;

    public function departmentInfo()
    {
        return $this->belongsTo(ClgDepartmentOld::class, 'department', 'department');
    }

    public function courseInfo()
    {
        return $this->belongsTo(ClgSkillDevelopment::class, 'course', 'id');
    }
}
