<?php

namespace App\Models\Platform;

use Illuminate\Database\Eloquent\Model;

class TenantDomain extends Model
{
    protected $connection = 'landlord';
    protected $guarded = ['id'];
    protected $casts = ['is_primary' => 'boolean'];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    /** Lower-case host without port or a trailing dot. */
    public static function normalise(string $host): string
    {
        return rtrim(strtolower(preg_replace('/:\d+$/', '', trim($host))), '.');
    }
}
