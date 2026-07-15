<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TestimonialContent extends Model
{
    protected $fillable = [
        'testimonial_name',
        'testimonial_designation',
        'testimonial_review',
        'testimonial_rating',
        'testimonial_image',
    ];
}
