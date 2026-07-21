<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CourseSeat extends Model
{
    use HasFactory;
    protected $table = 'course_seats';
        protected $fillable = ['department', 'course', 'session', 'year', 'month', 'total_seat'];
}
