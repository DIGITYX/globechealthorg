<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AddSign extends Model
{
    use HasFactory;
    public $table = 'add_sign';
    public $timestamps = false;
    protected $fillable = [
        'examination_controller',
        'prepared_by',
        'checked_by',
        'verified_by',
        'director_academics',
        'stamp_pic',
    ];
}
