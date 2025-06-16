<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AddSign extends Model
{
    use HasFactory;
    protected $fillable = [
        'examination_controller',
        'prepared_by',
        'checked_by'
    ];
}
