<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdmissionAcademicDetails extends Model
{
    use HasFactory;
    public $table = 'admission_academicdetails';
    protected $fillable = [
        'application_no', 'last_qualification', 'class_tenth', 'class_tenth_percentage', 'class_tenth_board_council',
        'class_twelveth', 'class_twelveth_percentage', 'class_twelveth_board_council', 'diploma', 'diploma_percentage', 'diploma_board_council',
        'master', 'master_percentage', 'master_board_council',
    ];

    public function onlineApplication()
    {
        return $this->belongsTo(OnlineApplication::class, 'application_no', 'online_applicant_applicstion_no');
    }
}
