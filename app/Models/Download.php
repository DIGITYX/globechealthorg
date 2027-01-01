<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * One file in the public downloads library.
 *
 * A withdrawn file is switched off, never deleted: a brochure or a circular that
 * was published once may still be quoted back at the Council, and the office
 * needs to be able to see what was on the site and when.
 */
class Download extends Model
{
    protected $table = 'downloads';

    /**
     * Canonical categories. The admin form offers only these and the controller
     * validates against them, so the same heading cannot appear twice on the
     * public page under two spellings.
     */
    public const CATEGORIES = [
        'Prospectus & Brochures',
        'Admission Forms',
        'Examination',
        'Certificates & Documents',
        'Study Centre / Affiliation',
        'Notices & Circulars',
        'Policies',
        'Other',
    ];

    protected $fillable = [
        'title', 'description', 'category', 'file_path', 'file_name',
        'file_size', 'file_mime', 'is_active', 'position', 'uploaded_by',
    ];

    protected $casts = ['is_active' => 'boolean'];

    /** What the public page shows: category order first, then the office's own order. */
    public function scopePublished($query)
    {
        return $query->where('is_active', true)->orderBy('category')->orderBy('position')->orderByDesc('id');
    }

    /** "1.4 MB" — what a visitor needs to know before tapping on mobile data. */
    public function sizeText(): string
    {
        $bytes = (int) $this->file_size;
        if ($bytes <= 0) {
            return '';
        }
        if ($bytes < 1024) {
            return $bytes . ' B';
        }
        if ($bytes < 1048576) {
            return round($bytes / 1024) . ' KB';
        }

        return round($bytes / 1048576, 1) . ' MB';
    }

    /** "PDF", "DOCX" — taken from the stored name, which the office controls. */
    public function kind(): string
    {
        return strtoupper(pathinfo((string) $this->file_name, PATHINFO_EXTENSION)) ?: 'FILE';
    }
}
