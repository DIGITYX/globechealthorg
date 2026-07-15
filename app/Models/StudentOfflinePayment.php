<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentOfflinePayment extends Model
{
    use HasFactory;
    public $table = 'student_offline_payments';
    public $timestamps = false;
    protected $fillable = [
        'student_enrollment_no_four',
        'supported_document',
    ];

    public function student()
    {
        return $this->belongsTo(StudentPersonalDetails::class, 'student_enrollment_no_four', 'applicant_enrollment_no');
    }
}
