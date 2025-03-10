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
        'applicant-first-name',
        'applicant-last-name',
        'applicant-father-name',
        'applicant-mother-name',
        'applicant-mobile-no',
        'applicant-email-id',
        'applicant-aadhaar-no',
        'applicant-caste',
        'applicant-gender',
        'applicant-religion',
        'applicant-physicallychallenged',
        'applicant-blood-grp',
        'applicant-course-department',
        'applicant-nationality',
        'applicant-address'
    ];
}
