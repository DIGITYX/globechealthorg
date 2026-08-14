<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClgSessionOld extends Model
{
    protected $table = "session_old";

    protected $fillable = [
        'session_name', 'start_date', 'end_date', 'status', 'is_current',
    ];

    protected $casts = ['is_current' => 'boolean'];

    public $timestamps = true;
    const CREATED_AT = 'created_at';
    const UPDATED_AT = null;
}
