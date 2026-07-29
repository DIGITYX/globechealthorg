<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClgCertificate extends Model
{
    protected $table = "clg_certificate";

    protected $fillable = [
        'serial_no',
        'student_name',
        'father_name',
        'dob',
        'result_status',
        'enrollment_no',
        'course',
        'duration',
        'center_name',
        'center_code',
        'exam_month',
        'date_of_issue',
        'grade',
        'profile_image',
        'status',
        'deleted',
    ];

    public $timestamps = true;
    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';
}
