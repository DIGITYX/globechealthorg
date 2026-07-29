<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClgAdmission extends Model
{
    protected $table = "clg_admission";

    protected $fillable = [
        'email_id', 'mobile_no', 'center_name', 'profile', 'admission_no',
        'qualification', 'department', 'course', 'session', 'name',
        'father_name', 'address', 'states', 'pin', 'caste', 'religion',
        'gender', 'challenged', 'nationality', 'aadhaar_number', 'dob',
        'approved', 'rejected', 'pending', 'duration', 'months',
        'adhaar_pdf', 'mother_name', 'enrollment_number', 'departmentName',
        'courseName', 'center', 'blood', 'identification', 'whatsapp_no',
        'father_mobile', 'mother_mobile', 'present_address', 'present_state',
        'present_pin_code', 'permanent_address', 'local_guardian',
        'certificate_serial_no', 'certificate_date', 'session_session',
        'id_card_date', 'admit_card_date', 'certificate_barcode_serial_no',
        'certificate_no', 'center_result', 'edit_center', 'fee_status',
        'center_marksheet', 'certificate_exam', 'receipt_serial_no',
        'receipt_barcode_serial_no', 'receipt_date', 'receipt', 'receipt_no',
        'usertype', 'fee', 'qualifying_exam', 'qualifying_year', 'score', 'rank',
        'tenth_board', 'tenth_year', 'tenth_total_marks', 'tenth_marks_obtained', 'tenth_percentage',
        'twelve_board', 'twelve_year', 'twelve_total_marks', 'twelve_marks_obtained', 'twelve_percentage',
        'other_board', 'other_year', 'other_total_marks', 'other_marks_obtained', 'other_percentage',
        'physics', 'chemistry', 'math', 'biology', 'english', 'pcm', 'pcb', 'percentage',
        'physics_pcm', 'chemistry_pcm', 'math_pcm', 'biology_pcm', 'english_pcm',
        'payment_fee', 'payment_name', 'payment_email', 'payment_mobileno',
        'signature', 'age_proof', 'tenth_marksheet', 'school_lv_cert',
        'twelve_marksheet', 'migrataion_cert', 'physical_chll', 'cast_cert', 'other_doc',
        'marksheet', 'certificate', 'id_card', 'admit_card',
    ];

    public $timestamps = true;
    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';
}
