<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InstituteRenewalPlan extends Model
{
    public $table = 'institute_renewal_plans';
    public $timestamps = false;
    protected $fillable = [
        'duration_years',
        'price',
        'status',
        'created_at',
        'updated_at',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}
