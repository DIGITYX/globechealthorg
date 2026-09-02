<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BankDetail extends Model
{
    protected $fillable = [
        'qr_image',
        'account_number',
        'ifsc_code',
        'holder_name',
        'bank_name',
        'branch_name',
    ];
}
