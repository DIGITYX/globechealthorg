<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClgExamHeld226 extends Model
{
    protected $table = "exam_held_22_26";

    protected $fillable = [
        'department', 'course', 'session', 'year', 'semester', 'calendar_year',
        'batch', 'exam_held', 'date_of_publication', 'date_of_issue',
    ];

    public $timestamps = true;
    const CREATED_AT = 'created_at';
    const UPDATED_AT = null;
}
