<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InstituteAffiliation extends Model
{
    use HasFactory;

    public $table = 'institute_affiliations';

    protected $fillable = [
        'institute_id',
        'field_type',
        'value',
    ];

    public function institute()
    {
        return $this->belongsTo(AddInstitute::class, 'institute_id');
    }
}
