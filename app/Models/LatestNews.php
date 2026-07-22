<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LatestNews extends Model
{
    use HasFactory;

    protected $table = 'latest_news';

    protected $fillable = [
        'news_content',
        'new_until',
        'is_active',
    ];

    protected $casts = [
        'new_until' => 'date',
        'is_active' => 'boolean',
    ];

    /**
     * Check if this news item is still "new" (should show badge)
     */
    public function getIsNewAttribute(): bool
    {
        return $this->new_until && now()->startOfDay()->lessThanOrEqualTo($this->new_until);
    }
}
