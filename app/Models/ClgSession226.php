<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClgSession226 extends Model
{
    protected $table = "session_22_26";

    protected $fillable = [
        'session_name', 'start_date', 'end_date', 'status', 'is_current',
    ];

    protected $casts = ['is_current' => 'boolean'];

    public $timestamps = true;
    const CREATED_AT = 'created_at';
    const UPDATED_AT = null;
}
