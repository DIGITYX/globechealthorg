<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OldStudents extends Model
{
    use HasFactory;
    protected $connection = "old_mysql";
    protected $table = "clg_admission_old";

    protected $fillable = [
        'serial_no',
        'result_status',
        'email_id',
        'mobile_no',
        'center_name',
        'center_code',
        'exam_month',
        'renewal_date',
        'grade',
        'created_at',
        'updated_at',
        'status',
        'deleted',
        'profile',
        'password',
        'student_name',
        'student_address',
        'admission_date',
        'admission_no',
        'marksheet_delete',
        'marksheet_deleted',
        'qualification',
        'percentage',
        'department',
        'course',
        'session',
        'name',
        'father_name',
        'address',
        'states',
        'pin',
        'caste',
        'religion',
        'gender',
        'challenged',
        'nationality',
        'aadhaar_number',
        'profile_image',
        'dob',
        'approved',
        'rejected',
        'pending',
        'duration',
        'months',
        'adhaar_pdf',
        'mother_name',
        'enrollment_number',
        'departmentName',
        'courseName',
        'center',
        'marksheet_status',
        'marksheet_date',
        'marksheet',
        'certificate',
        'id_card',
        'admit_card',
        'blood',
        'identification',
        'whatsapp_no',
        'father_mobile',
        'mother_mobile',
        'present_address',
        'present_state',
        'present_pin_code',
        'permanent_address',
        'permanent_state',
        'permanent_pin_code',
        'local_guardian',
        'booking_amount',
        'term',
        'certificate_serial_no',
        'certificate_date',
        'session_session',
        'id_card_date',
        'admit_card_date',
        'certificate_barcode_serial_no',
        'certificate_no',
        'center_result',
        'edit_center',
        'fee_status',
        'center_marksheet',
        'certificate_exam'
    ];
    public function departmentInfo()
    {
        return $this->belongsTo(CreateDepartment::class, 'department', 'academic_department_name');
    }

    public function courseInfo()
    {
        return $this->belongsTo(CreateCourse::class, 'course', 'academic_course_name');
    }
}

