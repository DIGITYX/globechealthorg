<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class YoutubeContent extends Model
{
    use HasFactory;
    public $table = 'youtube_contents';
    protected $fillable = [
        'video_img_tag',
        'video_img',
        'video_url',
        // Popular Stories synced from the YouTube channel (App\Support\YoutubeChannel)
        'video_id',
        'title',
        'description',
        'published_at',
        'duration_seconds',
        'views',
        'is_short',
        'category',
        'is_visible',
        'source',
    ];

    protected $casts = [
        'published_at' => 'date',
        'is_short' => 'boolean',
        'is_visible' => 'boolean',
    ];
}
