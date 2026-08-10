<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OldCenterFee extends Model
{
    use HasFactory;

    protected $table = 'old_center_fees';

    protected $fillable = [
        'department',
        'course',
        'old_fee1',
        'old_fee2',
        'old_fee3',
        'consultant_fee',
    ];

    protected function casts(): array
    {
        return [
            'old_fee1'       => 'decimal:2',
            'old_fee2'       => 'decimal:2',
            'old_fee3'       => 'decimal:2',
            'consultant_fee' => 'decimal:2',
        ];
    }
}
