<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClgOccupied226 extends Model
{
    protected $table = "occupied_22_26";

    protected $fillable = [
        'department', 'course', 'session', 'year', 'month', 'total_seats',
        'filled_seats', 'status',
    ];

    public $timestamps = true;
    const CREATED_AT = 'created_at';
    const UPDATED_AT = null;
}
