<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * A review written by a signed-in student or study centre, waiting for the
 * office to approve it. Approving copies it into TestimonialContent, which is
 * what the landing page shows.
 */
class StudentReview extends Model
{
    protected $fillable = [
        'source', 'enrollment_no', 'student_type', 'institute_id', 'name', 'designation', 'course',
        'rating', 'review', 'consent', 'status', 'reject_reason', 'reviewed_at', 'reviewed_by',
        'testimonial_id', 'ip',
    ];

    protected $casts = [
        'consent' => 'boolean',
        'rating' => 'integer',
        'reviewed_at' => 'datetime',
    ];

    public const STATUSES = ['pending' => 'Waiting for approval', 'approved' => 'On the website', 'rejected' => 'Not used'];

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }
}
