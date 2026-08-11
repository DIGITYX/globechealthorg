<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClgBatchSchedule226 extends Model
{
    protected $table = "batch_schedule_22_26";

    protected $fillable = [
        'department', 'course', 'session', 'batch_month', 'status',
    ];

    public $timestamps = true;
    const CREATED_AT = 'created_at';
    const UPDATED_AT = null;

    public function departmentInfo()
    {
        return $this->belongsTo(ClgDepartment226::class, 'department', 'department');
    }

    public function courseInfo()
    {
        return $this->belongsTo(ClgSkillDevelopment226::class, 'course', 'id');
    }
}
