<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LandingStatistic extends Model
{
    protected $table = 'landing_statistics';
    public $timestamps = true;
    protected $fillable = ['stat_key', 'stat_value', 'use_dynamic'];
    protected $casts = [
        'stat_value' => 'integer',
        'use_dynamic' => 'boolean',
    ];
}