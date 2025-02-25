<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MemberContent extends Model
{
    use HasFactory;
    public $table = 'member_contents';
    public $timestamps = false;
    protected $fillable = [
        'member_name',
        'member_img',
    ];
}
