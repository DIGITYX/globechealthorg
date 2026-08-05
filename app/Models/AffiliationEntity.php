<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AffiliationEntity extends Model
{
    use HasFactory;

    public $table = 'affiliation_entities';

    protected $fillable = [
        'field_type',
        'value',
    ];

    public const FIELD_TYPES = [
        'affiliation_type' => 'Affiliation Type',
        'scope_of_affiliation' => 'Scope of Affiliation',
        'level_of_courses' => 'Level of Courses',
    ];
}
