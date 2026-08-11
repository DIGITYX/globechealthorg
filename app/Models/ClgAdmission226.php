<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClgAdmission226 extends Model
{
    protected $table = "clg_admission_22_26";

    public $incrementing = false;
    protected $keyType = 'int';

    protected $fillable = [
        'id',
        'email_id', 'mobile_no', 'center_name', 'profile', 'admission_no',
        'qualification', 'department', 'course', 'session', 'name',
        'father_name', 'mother_name', 'address', 'states', 'pin', 'caste', 'religion',
        'gender', 'challenged', 'nationality', 'aadhaar_number', 'dob',
        'approved', 'rejected', 'pending', 'duration', 'months',
        'adhaar_pdf', 'enrollment_number', 'departmentName', 'courseName',
        'center', 'blood', 'present_address', 'present_state', 'present_pin_code',
        'session_session', 'certificate_serial_no', 'certificate_no',
        'marksheet', 'certificate', 'id_card', 'admit_card',
        'status', 'deleted', 'password',
    ];

    public $timestamps = false;
}
