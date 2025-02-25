<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BlogsContent extends Model
{
    use HasFactory;
    public $table = 'blogs_contents';
    public $timestamps = false;
    protected $fillable = [
        'blog_title',
        'blog_content',
        'blog_image',
    ];
}
