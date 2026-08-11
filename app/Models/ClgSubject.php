<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClgSubject extends Model
{
    protected $table = "clg_subject";

    protected $fillable = [
        'subject', 'subject_code', 'topic', 'courseName', 'department',
        'duration', 'term', 'theory_maximum_marks', 'practical_maximum_marks',
        'course', 'years', 'theory_maximum_hours', 'practical_maximum_hours',
        'status', 'deleted',
    ];

    public $timestamps = true;
    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'created_at';
}
