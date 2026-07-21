<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Eligibility extends Model
{
    use HasFactory;
    public $table = 'eligibility';
    protected $fillable = ['name', 'duration', 'qualification_level'];
}
