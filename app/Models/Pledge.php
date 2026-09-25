<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pledge extends Model
{
    protected $fillable = [
        'pledge_no',
        'name',
        'profile_picture',
        'father_name',
        'mother_name',
        'mobile_no',
        'email',
        'nationality',
        'dob',
        'village',
        'post',
        'city',
        'district',
        'pin',
        'state',
        'professional_qualification',
        'pledge_field',
        'gender',
        'religion',
        'payment_mode',
        'payment_transaction_id',
        'payment_document',
        'payment_status',
        'status',
        'rejected_reason',
        'approved_at',
    ];

    protected $casts = [
        'dob' => 'date',
        'approved_at' => 'datetime',
    ];
}
