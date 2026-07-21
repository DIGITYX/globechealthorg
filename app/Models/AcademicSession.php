<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AcademicSession extends Model
{
    use HasFactory;
    protected $fillable = ['session_name', 'start_date', 'end_date', 'status', 'is_current', 'student_type'];

    protected $casts = ['is_current' => 'boolean'];
}
