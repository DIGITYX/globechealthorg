<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CareerApplication extends Model
{
    protected $table = 'career_applications';

    protected $fillable = [
        'career_job_id',
        'job_title',
        'organization',
        'name',
        'email',
        'phone',
        'experience',
        'note',
        'resume_path',
        'resume_name',
        'is_read',
    ];

    protected $casts = [
        'is_read' => 'boolean',
    ];

    public function job()
    {
        return $this->belongsTo(CareerJob::class, 'career_job_id');
    }
}
