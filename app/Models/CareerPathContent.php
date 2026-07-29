<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CareerPathContent extends Model
{
    use HasFactory;
    public $table = 'career_path_contents';
    protected $fillable = [
        'title',
        'short_desc',
        'content',
        'is_visible',
        'created_at',
        'updated_at',
    ];
}
