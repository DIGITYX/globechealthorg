<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CourseContent extends Model
{
    use HasFactory;
    public $table = 'course_contents';
    protected $fillable = [
        'course_title',
        'about_course',
        'course_description',
        'academic_course_id',
        'poster_key',
        'display_order',
        'is_visible',
        'course_img_tags',
        'course_img',
        'course_img_thumb'
    ];

    protected $casts = [
        'is_visible' => 'boolean',
    ];

    public function department()
    {
        return $this->belongsTo(CreateDepartment::class, 'department', 'academic_department_name');
    }

    /**
     * The course master row this card stands for, when there is one. The
     * detail page reads duration, eligibility, overview, outcomes and careers
     * from here, so a card and the course it advertises cannot disagree.
     */
    public function academicCourse()
    {
        return $this->belongsTo(CreateCourse::class, 'academic_course_id');
    }

    /**
     * The card heading. Older rows have no course_title, so they fall back to
     * course_img_tags the way the page always read them.
     */
    public function getHeadingAttribute(): string
    {
        return trim((string) $this->course_title) ?: (string) $this->course_img_tags;
    }

    /** The small copy for the card; the full poster when there is none. */
    public function getCardImageAttribute(): string
    {
        return (string) ($this->course_img_thumb ?: $this->course_img);
    }

    /** Cards the public site shows, in the order the admin set. */
    public function scopeListed($query)
    {
        return $query->where('is_visible', true)
            ->orderBy('display_order')
            ->orderBy('id');
    }
}
