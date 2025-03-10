<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentPersonalDetails extends Model
{
    use HasFactory;
    public $table = 'studentpersonaldetails';
    public $timestamps = false;
    protected $fillable = [
        'partner_name',
        'partner_img',
    ];
}
