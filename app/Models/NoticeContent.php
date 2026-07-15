<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NoticeContent extends Model
{
    use HasFactory;
    public $table = 'notice_contents';
    public $timestamps = true;
    protected $fillable = [
        'notice_content',
        'notice_file',
        'new_until'
    ];
}
