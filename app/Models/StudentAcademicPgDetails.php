<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentAcademicPgDetails extends Model
{
    use HasFactory;
    public $table = 'student_academic_pg_details';
    protected $fillable = [
        'professionalinstitution', 'professionalboard', 'professionalfullmarks',
        'professionalmarksobtained', 'professionalsupporteddocument', 'student_enrollment_no_two',
        'masterinstitution', 'masterboard', 'masterfullmarks',
        'mastermarksobtained', 'mastersupporteddocument',
    ];

    public function student()
    {
        return $this->belongsTo(StudentPersonalDetails::class, 'student_enrollment_no_two', 'applicant_enrollment_no');
    }
}
