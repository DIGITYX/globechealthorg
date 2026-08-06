<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClgOnlineVerification extends Model
{
    protected $table = 'clg_online_verification';

    protected $fillable = [
        'certificate_id',
        'student_name',
        'profile',
        'father_name',
        'enrolment_no',
        'course',
        'duration',
        'dob',
        'result_status',
        'certificate_issue_date',
        'status',
        'deleted',
    ];

    public $timestamps = false;
}
