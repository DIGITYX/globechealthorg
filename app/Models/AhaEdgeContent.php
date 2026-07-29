<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AhaEdgeContent extends Model
{
    use HasFactory;
    public $table = 'aha_edge_contents';
    protected $fillable = [
        'title',
        'short_desc',
        'content',
        'image',
        'is_visible',
    ];
}
