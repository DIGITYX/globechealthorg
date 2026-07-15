<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class studentacademicdetails extends Model
{
    use HasFactory;
    public $table = 'studentacademicdetails';
    public $timestamps = false;
    protected $fillable = [
        'student_enrollment_no_one', 'class_ten_school_institution', 'class_ten_board_council',
        'class_ten_full_marks', 'class_ten_marks_obtained', 'class_ten_supported_document',
        'class_tw_school_institution', 'class_tw_board_council', 'class_tw_full_marks',
        'class_tw_marks_obtained', 'class_tw_supported_document',
    ];

    public function student()
    {
        return $this->belongsTo(StudentPersonalDetails::class, 'student_enrollment_no_one', 'applicant_enrollment_no');
    }
}
