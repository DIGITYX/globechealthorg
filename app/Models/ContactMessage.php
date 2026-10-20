<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    protected $table = 'contact_messages';

    protected $fillable = [
        'topic',
        'name',
        'phone',
        'email',
        'message',
        'is_read',
    ];

    protected $casts = [
        'is_read' => 'boolean',
    ];

    /** Topics offered as chips on the Contact Us form. */
    public const TOPICS = [
        'Admission',
        'Course Details',
        'Study Centre Affiliation',
        'Certificate Verification',
        'Other',
    ];
}
