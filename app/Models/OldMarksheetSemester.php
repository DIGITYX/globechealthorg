<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OldMarksheetSemester extends Model
{
    protected $table = 'old_marksheet_semesters';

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

    public function oldStudent()
    {
        return $this->belongsTo(OldStudentfromNew::class, 'enrollment_no', 'enrollment_no');
    }

    public function oldInstituteStudent()
    {
        return $this->belongsTo(OldStudentfromInstituteNew::class, 'enrollment_no', 'enrollment_no');
    }

    public function examHeld()
    {
        return $this->belongsTo(ClgExamHeldOld::class, 'exam_held_id');
    }

    public function marks()
    {
        return $this->hasMany(OldMarksheetSubmit::class, 'enrollment_no', 'enrollment_no')
            ->whereColumn('syllabus_year', 'syllabus_year');
    }
}
