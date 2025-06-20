<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentOfflinePayment extends Model
{
    use HasFactory;
    public $table = 'studentonfflinepayment';
    public $timestamps = false;
    protected $fillable = [
        'supported-document',
        'student_enrollment_no_four'
    ];
}
