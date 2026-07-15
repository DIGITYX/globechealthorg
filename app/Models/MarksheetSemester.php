<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MarksheetSemester extends Model
{
    protected $table = 'marksheet_semesters';

    protected $fillable = [
        'enrollment_no',
        'syllabus_year',
        'semester_label',
        'marksheet_status',
        'submitted_at',
        'approved_at',
        'rejected_at',
        'rejected_reason',
        'exam_held_id',
        'exam_held_date',
        'date_of_publication',
        'date_of_issue',
    ];

    public function student()
    {
        return $this->belongsTo(InstituteStudentPersonalDetails::class, 'enrollment_no', 'applicant_enrollment_no');
    }

    public function examHeld()
    {
        return $this->belongsTo(ExamHeld::class, 'exam_held_id');
    }

    public function marks()
    {
        return $this->hasMany(MarksheetSubmit::class, 'enrollment_no', 'enrollment_no')
            ->whereColumn('syllabus_year', 'syllabus_year');
    }
}
