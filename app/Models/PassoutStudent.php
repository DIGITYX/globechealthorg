<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PassoutStudent extends Model
{
    use HasFactory;
    public $table = 'passout_students';

    protected $fillable = [
        'enrollment_no', 'student_name', 'father_name', 'course_name',
        'institute_name', 'institute_id', 'student_type', 'status',
        'rejected_reason', 'requested_by', 'requested_by_id',
        'approved_by', 'approved_at', 'rejected_at',
        'consolidated_marksheet_no', 'migration_no', 'transcript_no',
        'certificate_no', 'passout_date', 'remarks',
        'total_marks', 'obtained_marks', 'percentage', 'division', 'result', 'passout_year',
    ];

    protected function casts(): array
    {
        return [
            'total_marks' => 'decimal:2',
            'obtained_marks' => 'decimal:2',
            'percentage' => 'decimal:2',
            'approved_at' => 'datetime',
            'rejected_at' => 'datetime',
        ];
    }

    public function adminStudent()
    {
        return $this->belongsTo(StudentPersonalDetails::class, 'enrollment_no', 'applicant_enrollment_no');
    }

    public function instituteStudent()
    {
        return $this->belongsTo(InstituteStudentPersonalDetails::class, 'enrollment_no', 'applicant_enrollment_no');
    }

    public function institute()
    {
        return $this->belongsTo(AddInstitute::class, 'institute_id');
    }

    public function approvedByAdmin()
    {
        return $this->belongsTo(Admin::class, 'approved_by');
    }

    public function marksheets()
    {
        return $this->hasMany(MarksheetSubmit::class, 'enrollment_no', 'enrollment_no');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    public function scopeForInstitute($query, int $instituteId)
    {
        return $query->where('institute_id', $instituteId);
    }
}
