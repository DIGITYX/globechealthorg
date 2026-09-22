<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExamHeld extends Model
{
    protected $table = 'exam_helds';

    protected $fillable = [
        'department',
        'course',
        'session',
        'year',
        'semester',
        'calendar_year',
        'batch',
        'exam_held',
        'date_of_publication',
        'date_of_issue',
    ];
}
