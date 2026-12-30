<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssistantQuestion extends Model
{
    protected $table = 'assistant_questions';

    protected $fillable = ['question', 'topic', 'course', 'answered', 'audience', 'ip'];

    protected $casts = ['answered' => 'boolean'];

    /** The ones worth the office's attention: nothing on the site answered them. */
    public function scopeUnanswered($query)
    {
        return $query->where('answered', false);
    }
}
