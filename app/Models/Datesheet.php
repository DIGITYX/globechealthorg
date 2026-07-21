<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Datesheet extends Model
{
    protected $table = 'datesheets';

    protected $fillable = [
        'department',
        'course',
        'session',
        'batch',
        'cal_year',
        'exam_held',
        'year',
        'semester',
        'subject_name',
        'subject_code',
        'exam_date',
        'start_time',
        'end_time',
        'max_hours',
    ];
}
