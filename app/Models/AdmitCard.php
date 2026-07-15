<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdmitCard extends Model
{
    protected $table = 'admit_cards';

    protected $fillable = [
        'institute_id',
        'student_id',
        'session',
        'batch',
        'exam_held',
        'year',
        'semester',
        'status',
        'generated_at',
        'hold_by',
        'roll_no',
    ];

    protected $casts = [
        'generated_at' => 'datetime',
    ];

    public function institute()
    {
        return $this->belongsTo(AddInstitute::class, 'institute_id');
    }

    public function student()
    {
        return $this->belongsTo(InstituteStudentPersonalDetails::class, 'student_id');
    }

    public function holdByAdmin()
    {
        return $this->belongsTo(Admin::class, 'hold_by');
    }
}
