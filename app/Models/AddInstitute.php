<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AddInstitute extends Model
{
    use HasFactory;
    public $table = 'add_institute';
    public $timestamps = false;
    protected $fillable = [
        'institute_name',
        'institute_email',
        'institute_date',
        'institute_end_date',
        'password'
    ];
}
