<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CourseSeat extends Model
{
    use HasFactory;
    protected $table = 'course_seats';
    protected $fillable = ['department', 'course', 'session', 'month', 'total_seat'];
}
