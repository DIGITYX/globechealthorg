<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CareerJob extends Model
{
    protected $table = 'career_jobs';

    /**
     * Canonical dropdown values. The admin form only lets these be chosen,
     * the controller validates against them, and the public filters are built
     * from the stored values — so a typo can never split the same city/type
     * into two filter options.
     */
    public const LOCATIONS = [
        'Kolkata',
        'Howrah',
        'Durgapur',
        'Siliguri',
        'West Bengal',
        'Remote',
    ];

    public const JOB_TYPES = [
        'Full-time',
        'Part-time',
        'Contract',
        'Internship',
    ];

    protected $fillable = [
        'title',
        'organization',
        'is_own',
        'location',
        'job_type',
        'experience',
        'salary',
        'description',
        'requirements',
        'responsibilities',
        'posted_at',
        'is_active',
    ];

    protected $casts = [
        'is_own' => 'boolean',
        'is_active' => 'boolean',
        'requirements' => 'array',
        'responsibilities' => 'array',
        'posted_at' => 'datetime',
    ];

    /** Openings currently shown on the public Careers page, newest first. */
    public function scopePublished($query)
    {
        return $query->where('is_active', true)->orderByDesc('posted_at')->orderByDesc('id');
    }

    /** "Posted today" / "Posted 3 days ago" / "Posted 2 weeks ago". */
    public function postedAgo(): string
    {
        $days = (int) ($this->posted_at ? $this->posted_at->diffInDays(now()) : 0);
        if ($days <= 1) {
            return 'Posted today';
        }
        if ($days < 7) {
            return 'Posted ' . $days . ' days ago';
        }
        $weeks = (int) round($days / 7);
        return 'Posted ' . $weeks . ' week' . ($weeks > 1 ? 's' : '') . ' ago';
    }
}
