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
        'class-ten-school-institution',
        'class-ten-board-council',
        'class-ten-full-marks',
        'class-ten-marks-obtained',
        'class-ten-supported-document',
        'class-tw-school-institution',
        'class-tw-board-council',
        'class-tw-full-marks',
        'class-tw-marks-obtained',
        'class-tw-supported-document',
        'professional-institution',
        'professional-board',
        'professional-fullmarks',
        'professional-marks-obtained',
        'professional-marks-document',
    ];
}
