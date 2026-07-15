<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InstituteWallet extends Model
{
    protected $table = 'institute_wallets';
    protected $fillable = [
        'institute_id',
        'balance',
        'total_credited',
        'total_debited',
    ];

    protected function casts(): array
    {
        return [
            'balance' => 'decimal:2',
            'total_credited' => 'decimal:2',
            'total_debited' => 'decimal:2',
        ];
    }

    public function institute()
    {
        return $this->belongsTo(AddInstitute::class, 'institute_id');
    }
}
