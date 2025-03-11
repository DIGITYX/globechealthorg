<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentOnlinePayment extends Model
{
    use HasFactory;
    public $table = 'student_academic_pg_details';
    public $timestamps = false;
    protected $fillable = [
        'online-tr-id',
        'online-tr-supported-document',
    ];
}
