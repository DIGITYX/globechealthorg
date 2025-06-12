<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Syllabus extends Model
{
    use HasFactory;
    public $table = 'syllabus';
    public $timestamps = false;
    protected $fillable = [
        'department',
        'course',
        'year',
        'semester',
        'subject_name',
        'theory_max_marks',
        'theory_max_hours',
        'practical_max_marks',
        'practical_max_hours',
        'topic',
    ];
}
