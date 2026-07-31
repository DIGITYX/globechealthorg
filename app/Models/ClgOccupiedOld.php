<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClgOccupiedOld extends Model
{
    protected $table = "occupied_old";

    protected $fillable = [
        'department', 'course', 'session', 'year', 'month', 'total_seats',
        'filled_seats', 'status',
    ];

    public $timestamps = true;
    const CREATED_AT = 'created_at';
    const UPDATED_AT = null;
}
