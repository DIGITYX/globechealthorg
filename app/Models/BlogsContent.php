<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BlogsContent extends Model
{
    use HasFactory;
    public $table = 'blogs_contents';
    protected $fillable = [
        'blog_title',
        'blog_content',
        'blog_image',
        'created_at',
        'updated_at',
    ];
    public function department()
    {
        return $this->belongsTo(CreateDepartment::class, 'department', 'academic_department_name');
    }
}

