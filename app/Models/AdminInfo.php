<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdminInfo extends Model
{
    protected $table = 'admin_info';

    protected $fillable = [
        'address',
        'phone',
        'email',
        'website',
        'emergency_contact',
        'facebook',
        'twitter',
        'instagram',
        'linkedin',
        'youtube',
        'thread',
        'created_at',
        'updated_at',
    ];

    public $timestamps = true;
    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';
}
