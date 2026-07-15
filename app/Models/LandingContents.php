<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LandingContents extends Model
{
    use HasFactory;
    public $table = 'landing_contents';
    public $timestamps = false;
    protected $fillable = [
        'landing_headline',
        'landing_videotagline',
        'landing_videofile'
    ];
}
