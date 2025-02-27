<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class YoutubeContent extends Model
{
    use HasFactory;
    public $table = 'youtube_contents';
    public $timestamps = false;
    protected $fillable = [
        'video_img_tag',
        'video_img',
        'video_url'
    ];
}
