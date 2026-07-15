<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentOnlinePayment extends Model
{
    use HasFactory;
    public $table = 'student_online_payments';
    public $timestamps = false;
    protected $fillable = [
        'student_enrollment_no_three',
        'online_tr_id',
        'online_tr_supported_document',
    ];

    public function student()
    {
        return $this->belongsTo(StudentPersonalDetails::class, 'student_enrollment_no_three', 'applicant_enrollment_no');
    }
}
