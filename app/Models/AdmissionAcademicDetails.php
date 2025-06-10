<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdmissionAcademicDetails extends Model
{
    use HasFactory;
    public $table = 'admission_academicdetails';
    public $timestamps = false;
    protected $fillable = [
        'application_no',
        'last_qualification',
        'class_tenth',
        'class_twelveth',
        'diploma',
    ];
}
